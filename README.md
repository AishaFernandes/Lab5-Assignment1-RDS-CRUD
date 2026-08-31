# Cloud Computing Lab 5 - Assignment 1

## Objective

To deploy an SQL database using Amazon RDS and connect it with an EC2-based web application to demonstrate CRUD operations.

## Architecture

User → EC2 → PHP/Nginx → Amazon RDS MySQL

## AWS Services Used

- Amazon EC2
- Amazon RDS MySQL
- Amazon VPC
- Security Groups

## Database

The application uses an Amazon RDS MySQL database.

The database contains two tables and is accessed by the EC2 application.

## CRUD Operations

The application demonstrates:

- Create
- Read
- Update
- Delete

## Security

The RDS database is accessed from the EC2 environment through the configured Security Group.

MySQL uses TCP port 3306.

No database credentials are stored in this repository.

## Application

The application is hosted on the EC2 instance.

## How to Run

1. Start the EC2 instance.
2. Ensure the RDS instance is available.
3. Ensure the EC2 Security Group can access RDS.
4. Start/verify Nginx and PHP-FPM.
5. Open the EC2 application URL.
6. Perform the CRUD operations.

## Evidence

The submission includes screenshots demonstrating:

- RDS deployment
- Database and tables
- EC2-to-RDS connection
- Create operation
- Read operation
- Update operation
- Delete operation
