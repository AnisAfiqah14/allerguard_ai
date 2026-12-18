# AllerGuard AI

A web-based food allergen checking application built with **Laravel** and **MySQL** to help users check ingredient lists and label records against food allergies.

## Setup Instructions (How to Run Locally)

Follow these steps to download and run the project on your PC using **Laragon** (or XAMPP):

### 1. Start Local Server
Open **Laragon** and click **Start All** (make sure both **Apache** and **MySQL** are running).

### 2. Clone the Repository
Go to your Laragon web folder (`C:\laragon\www`), right-click inside the folder, select **Open Git Bash here**, and run: 

    git clone https://github.com/AnisAfiqah14/allerguard_ai.git
    cd allerguard_ai

### 3. Install Dependencies
Since the `vendor` folder is not uploaded to GitHub, install it by running:

    composer install

*(Wait until the installation finishes.)*

### 4. Set Up the Environment File (`.env`)
Copy the example environment file and generate the application key:

    copy .env.example .env
    php artisan key:generate


### 5. Set Up and Connect the MySQL Database
1. Open **HeidiSQL** or **phpMyAdmin** and create a new empty database named `allerguard_db`.
2. Open the newly created `.env` file in VS Code and ensure the database settings look like this:
   
   DB_CONNECTION=mysql<br>
   DB_HOST=127.0.0.1<br>
   DB_PORT=3306<br>
   DB_DATABASE=allerguard_db<br>
   DB_USERNAME=root<br>
   DB_PASSWORD=

   *(Save the file with `Ctrl + S`.)*
3. **Import the Database:** Import the provided `allerguard_db.sql` file (located in this GitHub repository) into your `allerguard_db` database via **phpMyAdmin** or **HeidiSQL**. This will automatically create all required tables and sample reference data.  
   *(Alternative: You can also run `php artisan migrate` in the terminal to create the database tables automatically.)*

### 6. Enable Image Display (Storage Link)
Run the following command in the terminal (inside the project folder) so that uploaded label images can be displayed properly in the browser:

    php artisan storage:link


### 7. Run the Website
Start the Laravel development server:

    php artisan serve

Then open **http://127.0.0.1:8000** (or **http://allerguard.test** if using Laragon auto virtual host) in Google Chrome.
