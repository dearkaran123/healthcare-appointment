## Scenario A: Your healthcare app suddenly receives 10x traffic due to a marketing campaign. How would you scale your Laravel application on AWS to handle this load?

# 1. Pre-Scaling Architecture (Baseline Assumptions)

	Typical production stack:

		ALB (Application Load Balancer)
		EC2 / ECS / EKS running Laravel
		RDS (MySQL/PostgreSQL)
		ElastiCache (Redis)
		S3 + CloudFront
		Route53
		CloudWatch + WAF

# 2. Immediate Scaling Strategy (Before the Campaign)
 
 - A. Horizontal application scaling (Non-negotiable)
 
	Option 1: EC2 Auto Scaling Group
		Move Laravel app servers into an ASG
		Use Launch Templates
	
	Option 2 (Preferred): ECS Fargate

		Stateless containers
		Scale on:
			ALB request count
			CPU / Memory
		No server management
		
- B. Stateless Laravel configuration

	Mandatory changes:
		Sessions -> Redis
		Cache -> Redis
		Files -> S3
		Logs -> CloudWatch

# 3. Database Scaling (Most Common Bottleneck)
	
- A. Read scaling (Immediate win)

	Add RDS Read Replicas
	Route:
		Writes -> Primary
		Reads -> Replicas
	
- B. Connection management

	Use RDS Proxy
	Prevent connection exhaustion during traffic spikes
	
	
## Scenario B: You need to store patient medical documents (PDFs, images) securely. Which  AWS services would you use and why? Describe the architecture. 


# AWS Services & Architecture for Secure Medical Document Storage

- Core Services

	Amazon S3
		Primary storage for PDFs and images
			Server-Side Encryption (SSE-KMS)
			Private buckets (no public access)
			Versioning enabled

	AWS KMS
		Customer-managed encryption keys
		Key rotation and auditability (HIPAA-aligned)

	IAM (Least Privilege)
		App role can only access specific bucket paths
		No direct user access to S3

	CloudFront + Signed URLs
		Secure, time-limited access to documents
		Prevents direct S3 exposure

	AWS WAF
		Protects against abuse and unauthorized access
	
	CloudTrail + S3 Access Logs
		Full audit trail of document access (compliance)

- Architecture Flow

	1). User uploads document -> Laravel API
	2). API authenticates & authorizes user
	3). File stored in private S3 bucket (encrypted)
	4). Metadata saved in RDS (patient_id, file path, access rules)
	5). When accessed, API generates a signed CloudFront/S3 URL
	6). URL expires automatically (no permanent access)

- Why this works for healthcare

	End-to-end encryption
	No public exposure of PHI
	Strong access control & auditing
	Scales automatically
	HIPAA / GDPR friendly design
	
	
## Scenario C: You need to send appointment reminder emails to 50,000 patients every morning at 8 AM. How would you implement this efficiently on AWS? 


# Execution Flow
	- EventBridge (8 AM) triggers a Laravel command
	- Command queries appointments (read replica)
	- Enqueues 50,000 email jobs into SQS
	- Scaled workers process jobs in parallel
	- Emails sent via SES
	- Failures automatically retried; hard failures logged

# Efficiency & Safety Controls
	- Rate limiting aligned with SES send quotas
	- Chunked job dispatch (e.g., 500–1,000 per batch)
	- Idempotency key to prevent duplicate emails
	- Dead-Letter Queue (DLQ) for failed jobs
	- CloudWatch monitoring and alerts

# Why This Works
	- No single long-running process
	- Horizontally scalable
	- Fault-tolerant
	- Low cost
	- Production-safe for healthcare workloads
	