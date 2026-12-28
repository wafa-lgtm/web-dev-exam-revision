# Web development exam revision

Study pages for the Advanced Web Programming module: JavaScript, jQuery, AJAX, PHP, HTML and CSS.

![The JavaScript page explains events with a doorbell](docs/screenshots/javascript.png)

## The problem

Students often read an exercise together with its solution and learn little from it. These pages explain each idea in short steps, then keep hints and solutions hidden until you have tried.

## Who it is for

Third-year computer science students taking the module.

## Contents

| Page | Exercises |
|---|---|
| `course.html` | The course of every chapter in the exam, in 84 short lessons with 243 exercises |
| `javascript.html` | Tutorial 3, Ex 1-3 |
| `pdf/javascript-rules.pdf` | JavaScript rules to print before the exam |
| `pdf/javascript-practice-sheet-2.pdf` | Extra JavaScript exercises with answers, covering Tutorial 3, Ex 1-3 |
| `jquery.html` | Tutorial 3, Ex 4-5 |
| `ajax.html` | Tutorial 3, Ex 6-7 |
| `php.html` | Tutorial 4, Ex 1-5 |
| `design-html-css.html` | Tutorials 1 and 2 |

## What is in the exam (2026/2027)

- **Included:** Chapter 1, HTML, all of Chapter 3 (JavaScript, jQuery, AJAX), Chapter 4 Parts 3 to 5 (forms and files, MySQL, cookies, sessions and login).
- **Not included:** CSS, Chapter 4 Parts 1 and 2 (PHP basics, functions and dates). The pages mark these topics.

## Technologies

HTML, CSS and JavaScript for the pages. PHP, MySQL and `mysqli` for the runnable solutions in `php/`.

## Use it

Download the repository and open `index.html` in a browser.

To run the PHP solutions:

1. Copy the files of the `php` folder into `C:\xampp\htdocs\attendance` (or `C:\wamp64\www\attendance`).
2. Start Apache and MySQL.
3. Open `http://localhost/attendance/init.php`, then `signup.html` and `login.php`.

## Testing and known limitations

- There are no automated tests. The home page was opened in Chromium at desktop and phone sizes, without errors.
- After a login you are sent to `student.php`, `professor.php` or `admin.php`. The tutorial does not ask for their content, so create them yourself.
- The PHP code is for learning on a local computer, not for a public website.

## About the solutions

The solutions of Tutorials 3 and 4, and of Tutorial 1 Exercises 5 and 6 with the database schema, were written with AI assistance and are not the teacher's. The others follow the teacher's solutions.
