# Wasla: a freelancing platform for Palestinian freelancers

> Team capstone project. This is [Eman Hjazi](https://github.com/Eman-Hjazi)'s fork of [saadyasser/wasla-app](https://github.com/saadyasser/wasla-app), the team's repository. See [what I built](#my-contribution).

<img width="6001" height="4501" alt="Galaxy Tab S8 Ultra" src="https://github.com/user-attachments/assets/095d4429-8cb8-4e0a-948f-7346202c861f" />

## 📌 Project Overview
Many Palestinian freelancers struggle to find work because of unstable internet and electricity.  
This creates mistrust from clients, even though the freelancers have the skills to complete projects.  
Our platform provides a trustworthy environment where freelancers can showcase their skills and portfolios, while clients can find reliable talent efficiently.

**Problem Solved:**
- Our platform helps freelancers show their skills and portfolios.
- Clients can post projects and choose reliable freelancers.
- Ratings and feedback build trust.
- New graduates get training and certificates.
- Future AI recommendations will match freelancers to projects based on skills and personal challenges.

  <img width="1000" height="880" alt="logo" src="https://github.com/user-attachments/assets/e1f7a02e-7bba-4040-bc03-bb330c46edbf" />


---

## My contribution

I'm Eman, and I wrote most of the Laravel backend in [`backend/`](backend).

- **Database:** the schema for users, profiles, projects, proposals, reviews and skills ([migrations](backend/database/migrations)).
- **REST API:** projects with search, budget, experience level and skill filters, plus proposals, reviews, and freelancer and client profiles ([routes](backend/routes/api.php)).
- **Access rules:** separate freelancer and client routes, and [policies](backend/app/Policies) for projects, proposals and reviews. For example, a freelancer can apply once per project, and only while it is open.
- **Structure:** business logic lives in [service classes](backend/app/Services), and a factory creates the right profile for each user role.
- **Tests:** [feature tests](backend/tests/Feature) cover login, data ownership, and a project's path from application to review.

You can check this in the [commit history](https://github.com/Eman-Hjazi/wasla-app/commits/main/backend?author=Eman-Hjazi).

---

## 👥 Team Members & Roles
| Name | Role |
|------|------|
| [Eman Hjazi](https://github.com/Eman-Hjazi) | Backend Developer |
| [Mustafa](https://github.com/mustafamsm) | Backend Developer |
| [Raghad Abu Zainih](https://github.com/raghadabuzainih) | Frontend Developer |
| [Saad](https://github.com/saadyasser) | Frontend Developer |
| [Doaa](https://github.com/DoaaOsamaK) | UX/UI Designer |

---


## ⚙️ Technologies Used
- **UI/UX:** Figma.
- **Backend:** PHP, Laravel  
- **Frontend:** React, TypeScript, JavaScript, CSS, Tailwind CSS, Material-UI, NextAuth, Fetch API.
- **Database:** MySQL  
- **Version Control:** Git, GitHub  
- **Task Management:** [Trello](https://trello.com/b/o6qmPKz1/freelance-palestine)

---

## 🚀 Features (MVP)
- **User Management:** Secure registration, login, and profile management for freelancers and clients.  
- **Project Management:** Clients can post projects; freelancers can browse and submit proposals.  
- **Applications/Proposals:** Freelancers apply; clients accept a proposal.  
- **Ratings & Reviews:** Clients can rate freelancers after project completion.  
- **Search & Filtering:** Projects filtered by keyword, budget, experience level and skills.


<img width="4500" height="3000" alt="HandsHoldingTabletProMockup" src="https://github.com/user-attachments/assets/28f76c98-7165-4ce6-bf3c-572d5ec0bb61" />

---

## 🌟 Future Enhancements
- AI-powered recommendations for matching freelancers to projects.  
- Support Us page for sponsorships/donations.  
- Advanced analytics and dashboards.  
- Payment gateway integration.  

---

## 📝 Database design

```mermaid
erDiagram
    USER ||--o| FREELANCER_PROFILE : has
    USER ||--o| CLIENT_PROFILE : has
    CLIENT_PROFILE ||--o{ PROJECT : posts
    FREELANCER_PROFILE |o--o{ PROJECT : "is hired for"
    PROJECT ||--o{ PROPOSAL : receives
    FREELANCER_PROFILE ||--o{ PROPOSAL : submits
    PROJECT ||--o| REVIEW : gets
    CLIENT_PROFILE ||--o{ REVIEW : writes
    FREELANCER_PROFILE ||--o{ REVIEW : receives
    PROJECT }o--o{ SKILL : requires
    FREELANCER_PROFILE }o--o{ SKILL : has
    FREELANCER_PROFILE ||--o{ EDUCATION : lists
    FREELANCER_PROFILE ||--o{ CERTIFICATION : lists
    FREELANCER_PROFILE ||--o{ PORTFOLIO : lists
    FREELANCER_PROFILE ||--o{ SOCIAL_LINK : lists
```

The [full diagram with every column](backend/graph.png) is in the repository.

---

## 🏗️ System Architecture
>Our platform uses a **client–server model** with:

- **Frontend:** React + TypeScript communicates with the backend via REST APIs.
- **Backend:** Laravel (PHP) following the **MVC architecture**:
  - **Models:** Handle the database logic (Users, Projects, Proposals …).
  - **Controllers:** Process incoming requests and return responses.
  - **Views / API Resources:** Format data for the frontend.
  - **Routes:** Define API endpoints.
- **Database:** MySQL stores all persistent data.

---

## 🔄 User Flow
> Current implemented flow in the platform

### 1. Authentication & Onboarding
- User registers or logs in.  
- Completes profile setup (personal info, skills, portfolio, etc.).  

### 2. Project Lifecycle
- **Client**: Creates and publishes a project.  
- **Freelancer**: Browses available projects and submits proposals.  
- **Client**: Reviews proposals and selects a freelancer.  

---

📌 *Upcoming flows: Collaboration and Payment will be added in future releases.*


## 📡 API Documentation
Full request and response examples are in the [Apidog documentation](https://12r27tnz98.apidog.io/). All paths below start with `/api/v1`.

| Endpoint                              | Method | Description                                                    |
| ------------------------------------- | ------ | -------------------------------------------------------------- |
| `/register`                           | POST   | Register a new user (Freelancer/Client).                       |
| `/login`                              | POST   | Login with email & password to get access token.               |
| `/logout`                             | POST   | Logout and revoke current access token.                        |
| `/freelancer/certifications`          | GET    | Get all freelancer certifications.                             |
| `/freelancer/certifications`          | POST   | Add a new certification.                                       |
| `/freelancer/certifications/:id`      | PUT    | Update a freelancer certification.                             |
| `/freelancer/certifications/:id`      | DELETE | Delete a freelancer certification.                             |
| `/freelancer/educations`              | GET    | Get all freelancer educations.                                 |
| `/freelancer/educations`              | POST   | Add a new education.                                           |
| `/freelancer/social-links`            | GET    | Get all freelancer social links.                               |
| `/freelancer/social-links`            | POST   | Add a social link.                                             |
| `/freelancer/social-links/:id`        | PATCH  | Update a social link.                                          |
| `/freelancer/social-links/:id`        | DELETE | Delete a social link.                                          |
| `/projects/:project/apply`            | POST   | Apply for a project as freelancer (proposal).                  |
| `/freelancer/proposals/:proposal`     | PUT    | Update a proposal.                                             |
| `/freelancer/proposals/:proposal`     | DELETE | Delete a proposal.                                             |
| `/freelancer/profile`                 | GET    | Show freelancer profile.                                       |
| `/freelancer/profile`                 | PUT    | Update freelancer profile.                                     |
| `/freelancer/profile`                 | DELETE | Delete freelancer profile.                                     |
| `/freelancer/skills`                  | POST   | Add skills to freelancer profile.                              |
| `/freelancer/image`                   | POST   | Upload/update freelancer profile image.                        |
| `/projects`                           | POST   | Post a new client project.                                     |
| `/projects/:project`                  | GET    | Show project details.                                          |
| `/projects/:project`                  | PUT    | Update project details.                                        |
| `/projects/:project`                  | DELETE | Delete a project.                                              |
| `/projects/:project/complete`         | PUT    | Mark an in-progress project as completed.                      |
| `/proposal/:proposal/accept`          | PUT    | Accept a proposal and reject the others.                       |
| `/projects/{project}/reviews`         | POST   | Add a review for a project.                                    |
| `/reviews/{review}` | PUT    | Update a review for a project.                                 |
| `/client/profile`                     | GET    | Show client profile.                                           |
| `/client/profile`                     | PUT    | Update client profile.                                         |
| `/skills`                             | GET    | Get all skills list.                                           |
| `/projects`                           | GET    | Get all projects (with filters: skills, budget, search, etc.). |


---

## 📂 Project Structure

```plaintext
project/
│
├── backend/ # Laravel backend
├── frontend/ # React + TypeScript frontend
├── README.md # Project documentation
└── ...
```

## 📌 How to Run Locally

You need PHP 8.2+, Composer, Node.js and MySQL.

**1. Clone the repository**

```bash
git clone https://github.com/Eman-Hjazi/wasla-app.git
cd wasla-app
```

**2. Start the backend**

Create an empty MySQL database named `wasla_app`, then create `backend/.env` with your own database user and password:

```env
APP_NAME=Wasla
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:6565

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wasla_app
DB_USERNAME=root
DB_PASSWORD=
```

```bash
cd backend
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve --port=6565
```

The frontend expects the API on port 6565. The seeders add sample accounts, such as `client@example.com` and `freelancer1@example.com`, both with the password `12345678`.

**3. Start the frontend**

Create `frontend/.env.local` with any long random string as the secret:

```env
AUTH_SECRET=replace-with-a-long-random-string
```

In a second terminal, from the project folder:

```bash
cd frontend
npm install
npm run dev
```

Open http://localhost:3000.

**4. Run the backend tests**

The tests use a temporary SQLite database in memory, so your MySQL data stays untouched. They need the `pdo_sqlite` PHP extension.

```bash
cd backend
php artisan test
```

## Screenshots

### Landing page
<img width="1890" height="800" alt="1" src="https://github.com/user-attachments/assets/a1ac73fb-0f98-4d23-882f-32f4339b16dd" />


<img width="1899" height="919" alt="2" src="https://github.com/user-attachments/assets/29cf0f2a-8182-45ba-a7bb-2c1cf9ca8572" />


### Projects page
<img width="1920" height="904" alt="3" src="https://github.com/user-attachments/assets/cd8c45a1-3d21-4c6a-a01e-04d5b0298420" />


### Apply for job
<img width="1920" height="921" alt="4" src="https://github.com/user-attachments/assets/319bee9a-6ce9-492c-87d5-9be1e1dc6439" />


<img width="1920" height="924" alt="5" src="https://github.com/user-attachments/assets/85cac871-1b48-47f2-b226-fc45c87d7a35" />


### Client Profile
<img width="1920" height="923" alt="6" src="https://github.com/user-attachments/assets/818c7fa5-6a2d-45fa-adb6-340e7f61f139" />


<img width="1920" height="863" alt="7" src="https://github.com/user-attachments/assets/34052fcc-8b40-4849-9e38-51578e9a374c" />


<img width="1920" height="911" alt="8" src="https://github.com/user-attachments/assets/81c79ef8-1631-43bc-9eef-8b9128ae63e8" />


<img width="1920" height="915" alt="9" src="https://github.com/user-attachments/assets/685d808d-0bcb-4689-8e38-c58879b99021" />


### Post new job
<img width="1920" height="912" alt="10" src="https://github.com/user-attachments/assets/8bb07cca-52a9-4b04-bf10-64ad14043566" />


<img width="1920" height="909" alt="11" src="https://github.com/user-attachments/assets/0969b17b-b63a-4208-ae7d-da29b7a9bb45" />


<img width="1920" height="773" alt="12" src="https://github.com/user-attachments/assets/44853144-0be4-415c-8f5f-dd3e67053b7e" />


<img width="1542" height="835" alt="13 (2)" src="https://github.com/user-attachments/assets/3eebf966-b6ba-45d4-adeb-517ad83950c6" />


### Freelancer profile
<img width="1920" height="922" alt="14" src="https://github.com/user-attachments/assets/b9e988e4-18da-4ae6-96b5-e061fbd8ab0d" />


<img width="1920" height="910" alt="15" src="https://github.com/user-attachments/assets/66c3fdc5-1ad4-4c2a-8c7f-bc5bf044fa0e" />


<img width="1920" height="833" alt="16" src="https://github.com/user-attachments/assets/ceac15fa-05a7-4b63-9755-ba3ded6a0908" />

MIT License
