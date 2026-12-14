# QuickLoan – Scalable Loan Application Web Application on AWS

## Project Overview
QuickLoan is a web-based loan application platform deployed using AWS cloud services. Users can explore different loan categories and submit loan applications through a simple web interface.

The project demonstrates cloud infrastructure deployment, database integration, load balancing, auto scaling, and monitoring using AWS services.

## Architecture Diagram

![QuickLoan AWS Architecture](architecture-diagram.png)

## Technology Stack

**Application**
- HTML5
- CSS3
- PHP 8.2
- MySQL

**AWS Services**
- Amazon EC2
- Amazon RDS (MySQL)
- Amazon S3
- Application Load Balancer (ALB)
- Auto Scaling Group (ASG)
- Amazon VPC
- Internet Gateway
- NAT Gateway
- Amazon CloudWatch
- Amazon SNS

**Web Server:** Nginx

## Key Features
- Loan application form with multiple loan categories.
- PHP-based form submission.
- MySQL database integration.
- AWS load balancing for incoming traffic.
- Auto Scaling for application availability and scalability.
- CloudWatch monitoring and SNS notifications.
- Static assets and images organized for web delivery.

## Project Structure

```text
QuickLoan-AWS-Cloud-Project/
├── includes/
│   ├── db_connect.php
│   └── .env.example
├── nginx/
│   └── quickloan.conf
├── public/
│   ├── images/
│   ├── apply.php
│   ├── index.html
│   ├── styles.css
│   └── submit_application.php
├── screenshot/
├── architecture-diagram.png
├── .gitignore
└── QuickLoan_AWS_Project_Yunnus.pdf
```

## Screenshots

AWS infrastructure configuration, database setup, load balancing, Auto Scaling, CloudWatch alarms, and application screenshots are available in the `screenshot/` directory.

## AWS Project Screenshots

### VPC Architecture
![VPC](screenshot/vpc.png)

### Subnets
![Subnets](screenshot/subnet.png)

### Load Balancer
![Load Balancer](screenshot/LB.png)

### Target Group
![Target Group](screenshot/TG.png)

### Auto Scaling Group
![Auto Scaling](screenshot/ASG.png)

### CloudWatch Alarms
![CloudWatch Alarms](screenshot/alarms.png)

### Database
![Database](screenshot/database.png)

### S3 Bucket
![S3](screenshot/s3.png)

### Web Application
![Web Application](screenshot/web%20overview.png)

## Security Considerations
- Database credentials are not hardcoded in the shared source code.
- Environment variables are used for database configuration.
- `.env` files and private keys are excluded using `.gitignore`.
- Prepared statements are used for database queries.

## Learning Outcomes
- Hands-on experience with AWS cloud infrastructure.
- Configuring EC2, VPC, ALB, and Auto Scaling.
- Connecting PHP applications with MySQL databases.
- Understanding cloud monitoring and notifications.
- Managing project source code using Git and GitHub.

## Author
**Yunus Mangalgiri**

GitHub: https://github.com/yunnus14git

LinkedIn: https://www.linkedin.com/in/yunnus-mangalgiri

---

*This project was developed as a hands-on AWS Cloud Computing learning project.*


