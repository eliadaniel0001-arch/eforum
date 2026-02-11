# E-Forum | Online Discussion Platform 🚀

E-Forum is a complete, functional web-based discussion system developed from scratch. This project demonstrates the integration of a native Frontend, a robust PHP Backend, and a normalized MySQL database.



##  Project Overview
This system was built to satisfy the requirements for the Web Development coursework. It allows users to engage in meaningful discussions, categorized by topics, while providing administrative tools for content moderation.

##  Core Features
- **User Authentication:** Secure Registration and Login system.
- **Role-Based Access Control (RBAC):** - **User:** Can create, view, like, and comment on posts.
    - **Admin:** Full moderation privileges (can delete any post).
- **CRUD Operations:** Full Create, Read, Update, and Delete capabilities for forum posts.
- **Real-time Interactions:**
    - **Likes:** Prevent double-liking using a dedicated relational table.
    - **Comments:** Dynamic comment loading for every discussion thread.
- **Search & Filtering:** Instant filtering of posts by title, content, or category using Vanilla JavaScript.
- **Category Management:** Discussions are organized into categories like Technology, Sports, Education, and Entertainment.

##  Technical Stack
- **Frontend:** HTML5, CSS3, Native (Vanilla) JavaScript.
- **Backend:** PHP (Procedural/OOP style for server-side logic).
- **Database:** MySQL (Normalized to **Third Normal Form - 3NF**).
- **Communication:** **Fetch API** for asynchronous data exchange (AJAX).



##  Database Design (3NF)
The system uses a relational database with 6 normalized tables:
1. `users` - Stores account credentials and roles.
2. `posts` - Stores discussion threads.
3. `categories` - Logical grouping of discussions.
4. `comments` - User feedback on specific posts.
5. `likes` - Tracks user-to-post reactions.
6. `user_profiles` - Extended user information (Bio, Join Date).

##  Security Implementation
- **Password Hashing:** Uses `password_hash()` with BCRYPT for secure storage.
- **SQL Injection Prevention:** 100% implementation of **Prepared Statements** (`bind_param`).
- **Input Sanitization:** Protection against Cross-Site Scripting (XSS).
- **Session Management:** Secure server-side sessions to track user state.



## 🚀 Installation Guide
1. **Clone the repository:**
   ```bash
   git clone [https://github.com/eliadaniel0001-arch/eforum.git](https://github.com/eliadaniel0001-arch/eforum.git)