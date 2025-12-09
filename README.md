# Ad Script App
This is an ad script, that basically uses N8N workflow automation tool to help create AI descriptions for new adds.

# Features
- User authorization and authentication
- Ad Script creation and updates based on the N8N output

# Requirements
 - PHP >= 8.2
 - MYSQL >= 5.7
 - Composer
 - Docker

# Installation
1. Clone the repository
    ```bash
       git clone git@github.com:HristiyanBorisov/n8n-laravel.git 
       cd n8n-laravel
    ```

2. Install dependencies
    ```bash
     composer install
   ```

3. Copy .env.example to .env and configure the variables
    ``` bash
     cp .env.example .env
   ```
4. Start the server
    ``` bash
        make build
        make migrate
    ```
   
5. Testing
    ``` bash
        make test
    ```
