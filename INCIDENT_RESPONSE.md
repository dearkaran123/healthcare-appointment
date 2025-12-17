## Incident 1: Database Performance 

Your application is experiencing slow response times. Upon investigation: - API endpoints taking 5-8 seconds to respond - Database CPU at 95% - The appointments table has 5 million records - Query: SELECT * FROM appointments WHERE doctor_id = ? AND appointment_date >= 
NOW() 
Questions: 
● What's causing the issue? 
● How would you fix it immediately (within 15 minutes)? 
● What long-term optimizations would you implement? 

# 1. Root Cause Analysis — What’s causing the issue?

- Contributing factors

1). SELECT * fetches unnecessary columns (I/O amplification).
2). NOW() prevents certain index optimizations if the index is poorly designed.
3). Likely high request concurrency (multiple doctors polling upcoming appointments).
4). No result caching; repeated identical queries hitting the DB.
5). Possible table bloat (old/completed appointments not archived).

# 2. Immediate Fix (≤ 15 minutes)

- Step 1: Add a composite index (most critical)

	CREATE INDEX idx_appointments_doctor_date ON appointments (doctor_id, appointment_date);
	
	Typically drops query time from seconds to milliseconds.
	
- Step 2: Stop using SELECT *

		Change API query to only required fields:
			SELECT id, patient_id, appointment_date, status FROM appointments WHERE doctor_id = ? AND appointment_date >= NOW();

		Reduces disk reads and memory pressure immediately.
		
- Step 3: Verify execution plan

		EXPLAIN ANALYZE 
		SELECT id, patient_id, appointment_date, status FROM appointments WHERE doctor_id = ? AND appointment_date >= NOW();
		
		- Using index condition
		- No ALL scan
		
- Step 4: Temporary query limit (if UI allows)
	
	... ORDER BY appointment_date ASC LIMIT 50;

# 3. Long-Term Optimizations (Proper Fix)

- 1. Data Lifecycle Management (Critical at 5M+ rows)

	Archive old appointments
	-- Example
		appointments_archive (completed / cancelled older than 6 months)
		
- 2. Table Partitioning (Date-based)
	
	PARTITION BY RANGE (YEAR(appointment_date));
	
- 3. Query Pattern Optimization

	Use status filtering:

	WHERE doctor_id = ? AND status IN ('pending','confirmed') AND appointment_date >= NOW();

	Then index:
	
	(doctor_id, status, appointment_date)

- 4. Caching Layer (Redis)

	Cache per-doctor upcoming appointments:

	appointments:doctor:{id}:upcoming 
	TTL: 60–120 seconds
	
- 5. Read Replicas

	Route GET appointment APIs to replicas.
	Keep writes on primary.
	
- 6. Monitoring & Guardrails

	Slow query log enabled
	Alert when:
		Query > 500ms
		CPU > 70% for > 5 min
	Track index hit ratio

- 7. API-Level Improvements

	Pagination enforced
	Rate-limit polling clients
	Pre-fetch next-day schedules via cron
		
		
## Incident 2: Production Bug 

	Users report that appointment bookings are failing with "500 Internal Server Error" - Started happening 30 minutes ago after a deployment - Error logs show: "SQLSTATE[23000]: Integrity constraint violation" - 200+ failed booking attempts 

Questions: 
● What's your immediate action plan? 
● How would you investigate the root cause? 
● How would you prevent this in the future? 
		
# 1. Immediate Action Plan (First 10–15 Minutes)

- 1. Freeze the blast radius
		Pause booking traffic
			Temporarily disable the “Book Appointment” action (feature flag / maintenance toggle).
			If no flag exists, apply a WAF / route-level block to the booking endpoint.

		Communicate internally:
			Incident declared
			Booking API degraded

- 2. Roll back the deployment (highest probability fix)
		Since the issue started 30 minutes after deployment, rollback is the fastest recovery path.
		Redeploy last known good version:

			git revert <deploy_commit>
			php artisan migrate:rollback --step=1   # only if schema changed


		Validate:
			One successful booking in production
			Error rate drops to zero
			
- 3. Preserve forensic data

		Snapshot:
			Application logs
			Failed request payloads
			DB error logs
		Do not truncate logs until RCA is complete.
		
# 2. Root Cause Investigation

- Step 1: Identify the exact constraint violation

		From logs:

			SQLSTATE[23000]: Integrity constraint violation

		Run:

			SHOW ENGINE INNODB STATUS;

		And inspect Laravel logs for messages like:

		Duplicate entry

		Cannot add or update a child row

		Column cannot be null
		
- Step 2: Diff the last deployment

	Check:
		Migrations
			New constraints?
			Unique indexes?
		Model changes
			New required fields?
			Changed fillable/guarded?
		Validation logic
			Validation updated but frontend not deployed?
		Seeder or default values removed

		Example high-probability culprit:

			$table->unique(['doctor_id','appointment_date']);


# 3. Fix Strategy (After Stabilization)

- A. Application-level protection (mandatory)

		Never rely on DB errors for business rules.

		DB::transaction(function () use ($data) {
			if (Appointment::where('doctor_id',$data['doctor_id'])
				->where('appointment_date',$data['appointment_date'])
				->exists()) {
				throw ValidationException::withMessages([
					'appointment_date' => 'Slot already booked'
				]);
			}

			Appointment::create($data);
		});


		Result:

		No integrity violation

		User receives 409 Conflict, not 500

- B. Graceful error handling

		Catch DB exceptions explicitly:

		catch (\Illuminate\Database\QueryException $e) {
			if ($e->getCode() === '23000') {
				return response()->json([
					'message' => 'Appointment slot unavailable'
				], 409);
			}
			throw $e;
		}
		
		
		
## Incident 3: Security Breach 

You discover that patient data was accessed by an unauthorized user. - API logs show multiple successful calls to /api/patients/{id}/appointments - Requests came from a single IP address - Authentication tokens were valid 
Questions: 
● What security vulnerability likely exists? 
● What immediate steps would you take? 
● What security measures would you implement to prevent this?


- 1. Likely Security Vulnerability

		Based on the facts:

		Requests to /api/patients/{id}/appointments

		Authentication tokens were valid

		Single IP, multiple patient IDs

		Data accessed without authorization

		Primary vulnerability: Broken Object Level Authorization (BOLA / IDOR)

		The API likely checks authentication but not authorization.

		Typical flawed logic:

		// VulnerABLE
		public function appointments($patientId) {
			return Appointment::where('patient_id', $patientId)->get();
		}


		What's missing:

			Verification that the authenticated user is allowed to access that patient’s data

			This allows an attacker to:

			Obtain one valid token

			Increment or guess {id}

			Exfiltrate data for other patients

			This is an OWASP API Top 10 – API1: Broken Object Level Authorization issue.

			Secondary contributing issues

			Predictable sequential patient IDs

			No per-resource policy checks

			No anomaly detection on data access patterns

			Tokens not scoped (over-permissive)

- 2. Immediate Incident Response (First 30–60 Minutes)

		A. Contain the breach

			Revoke all active tokens associated with the offending user/IP

			DELETE FROM personal_access_tokens WHERE last_used_ip = 'x.x.x.x';

			Block the IP at:
				WAF / Load balancer
				Firewall

		B. Disable the affected endpoint temporarily

			Return 403 Forbidden for /api/patients/{id}/appointments
			Or enforce emergency authorization middleware

		C. Assess scope of exposure

			Identify:
				Which patient IDs were accessed
				Time window
				Fields returned
				Preserve logs for forensic review

			Notify:
				Security team
				Legal / compliance (HIPAA / GDPR obligations)

		D. Communicate transparently

			Internal incident report
			Prepare regulatory notification if required
			Draft user notification if PHI exposure is confirmed

- 3. Root Cause Investigation
		Check authorization logic

		Is the API validating:

			auth()->id() === patient.user_id?
			Doctor → patient relationship?
			Review policies, guards, middleware
			Check token scope

			Are tokens unrestricted?

			Can a patient token access other patients’ data?

			Check role enforcement

			Missing role-based or relationship-based access control

- 4. Preventive Security Measures (Mandatory)
		A. Enforce Object-Level Authorization (Non-Negotiable)
			Laravel Policy example:
			public function viewAppointments(User $user, Patient $patient)
			{
				return $user->id === $patient->user_id
					|| ($user->role === 'doctor' && $user->id === $patient->doctor_id);
			}

			Controller:

				$this->authorize('viewAppointments', $patient);
				Every {id} access must pass an authorization check.
	

