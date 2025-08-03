Laravel 12 Clean Architecture Demo
This is a Laravel 12 project demonstrating Clean Architecture with the Hexagonal (Ports and Adapters) pattern. The project implements a simple User Management feature, showcasing a clear separation of concerns for better testability and maintainability.
Project Structure

Domain Layer: Contains entities (User) and repository interfaces (UserRepositoryInterface).
Application Layer: Includes use cases (CreateUserUseCase, GetUserUseCase) and DTOs (UserDTO).
Infrastructure Layer: Handles framework-specific implementations, such as Eloquent repositories (EloquentUserRepository) and HTTP controllers (UserController).

Setup

Clone the repository:
git clone https://github.com/bilalzafar1/laravel-clean-architecture-demo.git
cd laravel-clean-architecture-demo


Install dependencies:
composer install


Set up environment:
cp .env.example .env
php artisan key:generate


Configure database in .env (e.g., use SQLite for simplicity):
DB_CONNECTION=sqlite


Create SQLite database:
touch database/database.sqlite


Run migrations:
php artisan migrate


Start the server:
php artisan serve



API Endpoints

POST /api/users: Create a new user.
curl -X POST http://localhost:8000/api/users \
     -H "Content-Type: application/json" \
     -d '{"name":"John Doe","email":"john@example.com"}'


GET /api/users/{id}: Retrieve a user by ID.
curl http://localhost:8000/api/users/1



License
This project is open-source and available under the MIT License.
