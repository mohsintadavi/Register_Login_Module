## Project Setup Guide

  # Installation
    1. Download the project
      - Either download the ZIP file or clone the repository.
      - git clone https://github.com/your-repo/project-name.git

    2. Install dependencies
      - Navigate to the project root folder and run: composer install
  
    3. Configure environment
      - Create a .env file in the project root with the following fields:
        # Database configuration
        DB_HOST=your_database_host
        DB_NAME=your_database_name
        DB_USER=your_database_user
        DB_PASS=your_database_password

        # Google OAuth configuration  
        GOOGLE_CLIENT_ID=your_client_id
        GOOGLE_CLIENT_SECRET=your_client_secret
        GOOGLE_REDIRECT_URI=http://localhost/project_folder_name/google_auth_callback.php

    4. Set up the database
      - Import the SQL file into your database using phpMyAdmin: db_files/user_registration.sql


## Google OAuth Setup

  1. Go to Google Cloud Console
  2. Create a new project.
  3. Navigate to API & Services → OAuth consent screen and configure your app.
  4. Go to Credentials → Create Credentials → OAuth 2.0 Client IDs.
  5. Choose Web application as the application type.
  6. Add the following Authorized Redirect URI:
    - http://localhost/project_folder_name/google_auth_callback.php

  7. Copy the Client ID and Client Secret into your .env file.



## How It Works

  1. Users must register first.
  2. Only registered users are allowed to log in.