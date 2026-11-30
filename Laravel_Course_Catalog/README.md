Laravel Course Catalog



Project Description



A simple Course Catalog web application developed using Laravel. It allows users to view all available courses and see the details of each course, including the instructor’s name.



Features



\* Display all courses.

\* Display course details.

\* Show instructor names.

\* Use Blade layouts and reusable components.

\* Use Eloquent relationships between courses and instructors.



Database



The project contains two tables:



\* Instructors

\* Courses



The database includes 3 instructors and 10 courses.



Technologies Used



\* PHP

\* Laravel

\* MySQL

\* Blade



Installation



1\. Clone or download the project.

2\. Install dependencies using composer install.

3\. Copy .env.example to .env.

4\. Create a database named course\_catalog.

5\. Configure the database settings in .env.

6\. Run php artisan key:generate.

7\. Run php artisan migrate --seed.

8\. Start the server using php artisan serve.



Laravel Request Lifecycle



When a user visits a URL, Laravel receives the HTTP request and checks the routes file. The request is sent to the appropriate controller. The controller retrieves the required data from the database using Eloquent models and returns a Blade view. Laravel then sends the generated HTML response to the user’s browser.

.

