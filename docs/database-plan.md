\# Database Planning – Job \& Application Tracker Portal



\## Initial Database Entities



| Entity | Purpose |

|---|---|

| Users | Stores registered user account information. |

| Companies | Stores company details. |

| Jobs | Stores job listings and their requirements. |

| Applications | Tracks users' applications for different jobs. |



\## Main Relationships



\- One company can have many job listings.

\- One user can submit many applications.

\- One job can receive many applications.

\- Each application belongs to one user and one job.



\## Database



\- Database Management System: MySQL

\- Database Name: placement\_job\_portal

\- Database Connection: Laravel `.env` configuration



\## Implementation Status



The MySQL database connection has been configured and verified. Laravel's default migrations have been executed successfully. The portal-specific entities and relationships are part of the initial database plan and will be implemented in later development stages.

