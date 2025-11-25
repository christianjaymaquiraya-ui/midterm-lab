# TweetLike - Twitter-like Social Media Application

A full-featured Twitter-like social media application built with Laravel 12, featuring user authentication, tweet management, likes, and user profiles.

## 📋 Project Description

TweetLike is a social media platform that allows users to share their thoughts in short messages (tweets). Users can create, edit, and delete their own tweets, like tweets from other users, and view user profiles with statistics. The application features a clean, responsive design using Tailwind CSS and implements secure authentication with Laravel Breeze.

## ✨ Features Implemented

### Core Features

#### 1. User Authentication
- ✅ User registration with name, email, and password
- ✅ Secure login and logout functionality
- ✅ Protected routes (only authenticated users can tweet and like)
- ✅ Password hashing using Laravel's built-in bcrypt
- ✅ Session-based authentication with Laravel Breeze

#### 2. Tweet Management
- ✅ **Create Tweet**
  - Form to create new tweets with 280-character limit
  - Real-time character counter with color indicators
  - Tweets stored with user_id and timestamp
  
- ✅ **Display Tweets**
  - Homepage shows all tweets from all users
  - Displays tweet content, author name, and timestamp
  - Tweets ordered by newest first (descending)
  - Responsive card-based layout
  
- ✅ **Edit Tweet**
  - Users can edit only their own tweets
  - Shows "edited" indicator on modified tweets
  - Real-time character count during editing
  - Authorization checks prevent unauthorized edits
  
- ✅ **Delete Tweet**
  - Users can delete only their own tweets
  - JavaScript confirmation prompt before deletion
  - Cascade deletion of related likes

#### 3. Like System
- ✅ Users can like any tweet (including their own)
- ✅ Users can unlike previously liked tweets
- ✅ Visual heart icon indicator (filled when liked)
- ✅ Like count displayed on each tweet
- ✅ Database constraint: one user can only like a tweet once
- ✅ Updates via form submission with instant feedback

#### 4. User Profile
- ✅ Profile page for each user
- ✅ Displays user's name, email, and join date
- ✅ Lists all tweets by the user (newest first)
- ✅ Shows total tweet count
- ✅ Shows total likes received across all tweets
- ✅ Edit and delete options on own tweets from profile

### Technical Implementation

#### 5. Database Design
- ✅ **users table**: id, name, email, password, timestamps
- ✅ **tweets table**: id, user_id (FK), content (max 280), is_edited, timestamps
- ✅ **likes table**: id, user_id (FK), tweet_id (FK), unique constraint, timestamps
- ✅ Foreign key relationships with cascade delete
- ✅ Appropriate data types and constraints
- ✅ Database migrations for all tables

#### 6. Code Quality
- ✅ **Controllers**: TweetController, LikeController with RESTful methods
- ✅ **Eloquent Models**: Tweet, Like, User with relationships
  - User hasMany Tweets and Likes
  - Tweet belongsTo User, hasMany Likes
  - Like belongsTo User and Tweet
- ✅ **Policy-based authorization**: TweetPolicy for update/delete
- ✅ Clean, organized code structure
- ✅ Blade components for reusable UI elements
- ✅ Form validation with Laravel validation rules

#### 7. UI/UX Design
- ✅ Fully responsive design (mobile and desktop)
- ✅ Clean, modern interface using Tailwind CSS
- ✅ Consistent styling throughout application
- ✅ User-friendly navigation with clear menu items
- ✅ Success messages for user actions
- ✅ Interactive elements (hover effects, transitions)
- ✅ Character counter with color indicators
- ✅ Intuitive form layouts

## 🚀 Installation Instructions

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js and NPM
- SQLite (included with PHP)

### Step-by-Step Setup

1. **Clone or download the project**
   ```bash
   cd midterm_lab
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install
   ```

4. **Create environment file**
   ```bash
   copy .env.example .env
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Create database file**
   ```bash
   # Windows PowerShell
   New-Item -ItemType File -Path database/database.sqlite -Force
   
   # Unix/Mac
   touch database/database.sqlite
   ```

7. **Run database migrations**
   ```bash
   php artisan migrate
   ```

8. **Build frontend assets**
   ```bash
   npm run build
   ```

9. **Start the development server**
   ```bash
   php artisan serve
   ```

10. **Access the application**
    - Open your browser and visit: `http://localhost:8000`

## 🗄️ Database Setup

The application uses SQLite for simplicity. The database configuration is already set in the `.env` file:

```env
DB_CONNECTION=sqlite
```

### Database Schema

**users table**
- id (primary key)
- name
- email (unique)
- password (hashed)
- created_at, updated_at

**tweets table**
- id (primary key)
- user_id (foreign key → users.id)
- content (string, max 280 characters)
- is_edited (boolean, default false)
- created_at, updated_at

**likes table**
- id (primary key)
- user_id (foreign key → users.id)
- tweet_id (foreign key → tweets.id)
- created_at, updated_at
- unique constraint on (user_id, tweet_id)

All foreign keys have cascade delete enabled for data integrity.

## 📸 Application Screenshots

### Homepage - All Tweets
The homepage displays all tweets from all users in reverse chronological order. Each tweet shows:
- Author name (clickable to view profile)
- Tweet content
- Timestamp with "edited" indicator if modified
- Like button with count
- Edit/Delete buttons for own tweets

### Registration Page
Users can create a new account by providing:
- Name
- Email address
- Password (automatically hashed)
- Password confirmation

### Login Page
Secure login form with:
- Email field
- Password field
- Remember me option
- Link to registration

### Create Tweet Page
Clean interface for posting new tweets:
- Large textarea with 280-character limit
- Real-time character counter
- Color indicators (green → yellow → red)
- Cancel and Tweet buttons

### Edit Tweet Page
Similar to create page but pre-filled with existing content:
- Shows current tweet content
- Character counter
- "edited" flag added after update

### User Profile Page
Comprehensive user profile showing:
- User name and email
- Member since date
- Total tweets count
- Total likes received count
- Grid of user's tweets with full functionality

## 🛠️ Technology Stack

- **Backend**: Laravel 12
- **Frontend**: Blade Templates, Tailwind CSS
- **Authentication**: Laravel Breeze
- **Database**: SQLite
- **JavaScript**: Vanilla JS for character counter
- **Icons**: SVG icons for UI elements

## 🔒 Security Features

1. **Password Hashing**: All passwords are hashed using bcrypt (Laravel default)
2. **CSRF Protection**: All forms include CSRF tokens
3. **Authorization**: Policy-based authorization for tweet editing/deletion
4. **Route Protection**: Middleware ensures only authenticated users can create/like tweets
5. **Mass Assignment Protection**: Model fillable arrays prevent unwanted data modification
6. **SQL Injection Prevention**: Eloquent ORM with parameter binding

## 📁 Project Structure

```
midterm_lab/
├── app/
│   ├── Http/Controllers/
│   │   ├── TweetController.php
│   │   ├── LikeController.php
│   │   └── ProfileController.php (Breeze)
│   ├── Models/
│   │   ├── User.php
│   │   ├── Tweet.php
│   │   └── Like.php
│   └── Policies/
│       └── TweetPolicy.php
├── database/
│   └── migrations/
│       ├── create_tweets_table.php
│       └── create_likes_table.php
├── resources/
│   └── views/
│       ├── tweets/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   └── user.blade.php
│       └── layouts/
│           ├── app.blade.php
│           └── navigation.blade.php
└── routes/
    └── web.php
```

## 🤖 AI Tools Used

This project was developed with the assistance of **GitHub Copilot** (Claude Sonnet 4.5 model):

### How AI was Used:
1. **Code Generation**: 
   - Generated controller methods with proper validation and authorization
   - Created Eloquent model relationships and helper methods
   - Built Blade templates with Tailwind CSS styling

2. **Database Design**: 
   - Suggested optimal migration structures
   - Implemented proper foreign key relationships
   - Added unique constraints for data integrity

3. **Best Practices**: 
   - Implemented Laravel conventions and naming standards
   - Applied security best practices (CSRF, authorization, password hashing)
   - Used RESTful routing patterns

4. **UI/UX Development**: 
   - Created responsive Tailwind CSS layouts
   - Implemented interactive JavaScript features
   - Designed user-friendly forms with validation feedback

5. **Documentation**: 
   - Generated comprehensive README documentation
   - Added inline code comments where necessary
   - Structured project for easy understanding

### Developer Contribution:
- Project requirements analysis and feature planning
- Testing and debugging
- User experience refinement
- Code review and optimization
- Final integration and deployment preparation

## 📝 License

This project is open-source and available for educational purposes.

## 👨‍💻 Author

Created as a midterm lab project demonstrating full-stack web development with Laravel.

---

**Note**: This application is for educational purposes and demonstrates core concepts of social media application development including authentication, CRUD operations, relationships, and authorization.
