# Build Hub — APK & IPA Distribution Portal

Build a production-ready web portal for sharing Android APK and iOS IPA builds.

## Tech Stack
Use the following technologies only:
- PHP 8+
- MySQL
- Bootstrap 5
- jQuery
- HTML5
- CSS3
- JavaScript

### Architecture Requirements
- Use **MVC pattern**
- **Separate**:
    - Controllers
    - Models
    - Views
    - Config
    - Helpers
- Use reusable layouts/components
- Follow clean coding standards
- Use responsive Bootstrap 5 UI
- Use prepared statements for all DB queries
- Do **NOT** use inline SQL in views
- Use session-based authentication
- Follow secure coding practices

---

## Main Features

### 1. Authentication
Implement login system using:
- Email
- Password

**Features**:
- Secure password hashing using `password_hash()`
- Login/logout functionality
- Session management
- Role-based access control (RBAC)
- Remember logged-in user session
- Unauthorized access protection

### 2. User Roles
There are 3 user types:
- **Admin**
- **Developer**
- **Tester**

---

## Admin Features
Admin has full access and can manage all aspects of the portal.

### Project Management
- Create, Edit, and Delete projects
- View project list
- **Project Fields**:
    - Project Name
    - Description
    - Platform (Android, iOS, or Both)
    - Status
    - Created Date

### Flavour Management
- Create, Edit, and Delete flavours for projects
- **Examples**: `dev`, `qa`, `staging`, `production`
- Each flavour belongs to a project.

### Build Type Management
- Create build types: `APK`, `IPA`

### User Management
- Create, Edit, and Disable users
- Reset passwords
- Assign roles (**Developer**, **Tester**)
- **User Fields**:
    - Name
    - Email
    - Password
    - Role
    - Platform Specialization (Android, iOS, or Both)
    - Status

### Project Assignment
- Assign developers and testers to projects
- Remove assignments
- Use a **many-to-many** relationship.

### Build Management
- View all uploaded builds
- Delete and Download builds
- Filter builds

---

## Developer Features
Developer has limited access.

### Features
- Login
- View assigned projects only
- Upload builds into assigned projects
- View own uploaded builds

### Build Upload Form
- **Fields**:
    - Project
    - Flavour
    - Build Type (`APK`, `IPA`)
    - Version Name
    - Version Code
    - Release Notes
    - Upload File
- **Validation**:
    - APK only for Android, IPA only for iOS
    - File size validation
    - Secure upload handling
    - Unique file names
    - Prevent executable uploads

### Storage & Structure
- **Storage Path**: `/uploads/projects/`
- **Folder Structure**: `/project-name/flavour/build-type/`

---

## Tester Features
Tester can:
- Login
- View assigned projects only
- View build list
- Download builds
- Search/filter builds

**Tester CANNOT**:
- Upload or Delete builds
- Manage users

---

## Database Design
Create a complete MySQL schema with the following requirements:

### Required Tables
- `users`
- `roles`
- `projects`
- `flavours`
- `build_types`
- `project_users`
- `builds`
- `login_logs`

### Details to Include
- Primary keys & Foreign keys
- Indexes
- `created_at` & `updated_at` timestamps

---

## Dashboard Requirements

### Admin Dashboard
Show:
- Total projects, developers, testers, and uploads
- Recent uploads

### Developer Dashboard
Show:
- Assigned projects
- Recent uploads
- Upload shortcut

### Tester Dashboard
Show:
- Assigned projects
- Latest builds
- Download count

---

## UI Requirements
Use **Bootstrap 5** admin panel design.

### General Requirements
- Responsive layout
- Sidebar menu & Top navbar
- Cards, Tables, and Pagination
- Search & Filters
- Modals & Toast notifications

### jQuery Integration
Use jQuery for:
- AJAX forms
- Dynamic dropdowns
- Validation
- File upload progress
- Search/filter without page reload

---

## Build Listing Features
The build list should support:
- **Operations**: Search, Pagination, Filters (Project, Flavour, Build type, Date, Uploader)
- **Columns**: Project, Flavour, Build type, Version, Uploaded by, Upload date, Download button

---

## Security Requirements
Implement:
- CSRF protection
- XSS prevention
- SQL injection prevention
- Session timeout
- File upload validation
- Access control middleware
- Secure file downloads

---

## API Requirements
Create REST APIs returning JSON responses for:
- Login
- Build upload
- Build list
- Download logs

---

## Additional Features
- Download counter
- Build activity logs
- Email notification on upload
- Recent uploads widget
- Version history

---

## Folder Structure
Generate the following directory structure:
- `/app`
- `/controllers`
- `/models`
- `/views`
- `/helpers`
- `/config`
- `/uploads`
- `/assets`
    - `/css`
    - `/js`
- `/vendor`

---

## Deliverables
1. Full database schema (SQL file)
2. Complete folder structure
3. Authentication system & Role-based middleware
4. Admin, Developer, and Tester modules
5. Build upload & Download modules
6. Responsive Bootstrap UI with jQuery AJAX integration
7. Sample seed data & Installation guide

---

## Coding Standards
- Use reusable functions
- Avoid duplicate code
- Use comments where necessary
- Use clean naming conventions
- Optimize DB queries
- Write scalable code

---

## Output Format
Generate code step-by-step in this order:
1. Database schema
2. Folder structure
3. Config setup
4. Authentication & Role middleware
5. Admin, Developer, and Tester modules
6. Upload system
7. UI implementation
8. AJAX integration
9. Final optimization

**Do NOT skip steps. Provide complete working code for every module.**