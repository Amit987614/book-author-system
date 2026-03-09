Book & Author Management System (Laravel 12)

A simple RESTful API built with Laravel 12 to manage Authors and their Books.
The project demonstrates CRUD operations, model relationships, and request validation.

Features

1.Author CRUD operations

2.Book CRUD operations

3.One-to-Many relationship (Author → Books)

4.Request validation using Laravel Form Requests

5.JSON API responses

Tech Stack

1.PHP

2.Laravel 12

3.Sqllite

4.Eloquent ORM

Setup Instructions
1. Clone the repository
git clone <repository-url>
cd book-author-system
2. Install dependencies
composer install

3. Generate application key
php artisan key:generate
4. Run migrations
php artisan migrate
5. Start the development server
php artisan serve

Server will run at:

http://127.0.0.1:8000
API Endpoints
Authors
Method	Endpoint	Description
GET	/api/authors	List all authors
POST	/api/authors	Create author
GET	/api/authors/{id}	Get author
PUT	/api/authors/{id}	Update author
DELETE	/api/authors/{id}	Delete author
Books
Method	Endpoint	Description
GET	/api/books	List all books
POST	/api/books	Create book
GET	/api/books/{id}	Get book
PUT	/api/books/{id}	Update book
DELETE	/api/books/{id}	Delete book
Example Request
Create Author
{
  "name": "J.K. Rowling",
  "email": "jk@example.com",
  "bio": "Author of Harry Potter"
}
Create Book
{
  "author_id": 1,
  "title": "Harry Potter",
  "isbn": "123456789",
  "published_year": 1997
}
Database Relationship

Author has many Books

Book belongs to Author

Author

Assignment project built using Laravel 12.