## Welcome Onboard

To setup this project, simply update your `.env` file with the appropriate values and run `composer install` to install the dependencies.

To run the project, simply do:

- php artisan migrate:fresh --seed (This will create the database tables and seed the database with some data)
- php artisan serve

## How It Works

- When making an order/purchase, you (a User) must first create a cart. The created cart's ID will be returned. This ID is what you will then use to subsequently add items to the cart.
- To add an item (product) to the cart, you need the item's (product) code. This can be gotten from the `products` table. These are some codes already available in the `ProductSeeder` class you can use.
- To get the total price of the cart, you need to call the `cart.total` route. This will return the total price in USD.

> Note: The Available routes are located in the `routes/web.php` file.

## Testing

- To run the tests, simply run `php artisan test`

## Assumptions

- When we are faced with a value with more than 2 decimal places, we won't literally round it up/down. For instance, a value of `16.475` will be assumed to be `16.47`.
- A product may only have one offer.

## Bonus

I believe that life should be simple. I mean, we were made to enjoy life in its full glory, right? Therefore, instead of going to your database to fetch a user's UUID (which, to the front-end, will be called an ID but corresponds to the `uuid` column on the database anyways) - and cart UUID (which, to the front-end, will be called an ID but corresponds to the `uuid` column on the database anyways) - for testing (especially via Postman), I've created a seeder that will create a default test user and cart for you. The default UUIDs are `user-1234-5678-9012` and `cart-1234-5678-9012`. You can change these in the `TestUserSeeder` and `TestCartSeeder` classes.

