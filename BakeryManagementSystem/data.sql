-- SQL script to insert sample data into the bakery_db tables.
-- To use this file, you can import it into phpMyAdmin after running setup.sql.

-- Use the created database
USE bakery_db;

--
-- Dumping data for table `users`
--
-- Note: Passwords should be hashed using a secure method like password_hash() in PHP.
-- The passwords here are placeholders. 'password123' is used for simplicity.
-- The admin user is already created in setup.sql. Here we add more users.
-- Assuming auto-increment starts from 2 if admin is 1.

INSERT INTO `users` (`name`, `email`, `password`, `phone_number`, `role`) VALUES
('John Doe', 'john.doe@customer.com', 'customer123', '123-456-7891', 'customer'),
('Jane Smith', 'jane.smith@bakery.com', 'staff123', '123-456-7892', 'staff'),
('Mike Johnson', 'mike.johnson@bakery.com', 'driver123', '123-456-7893', 'driver');

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`name`, `description`, `price`, `image_url`) VALUES
('Classic Chocolate Cake', 'A rich, moist chocolate cake with a creamy fudge frosting.', 35.50, '/images/chocolate-cake.jpg'),
('Artisanal Sourdough Bread', 'A crusty loaf of naturally leavened sourdough bread.', 8.00, '/images/sourdough-bread.jpg'),
('Blueberry Muffin', 'A soft and fluffy muffin packed with fresh blueberries.', 4.25, '/images/blueberry-muffin.jpg');

--
-- Dumping data for table `inventory`
--
-- Let's assume the product IDs are 1, 2, and 3 from the inserts above.

INSERT INTO `inventory` (`product_id`, `quantity`) VALUES
(1, 20), -- 20 Chocolate Cakes
(2, 50), -- 50 Sourdough Breads
(3, 100); -- 100 Blueberry Muffins

--
-- Dumping data for table `orders`
--
-- Let's create an order for customer John Doe (assuming user_id 2).

INSERT INTO `orders` (`customer_id`, `status`, `total_amount`) VALUES
(2, 'completed', 43.75);

--
-- Dumping data for table `order_items`
--
-- Let's add items to the order created above (assuming order_id 1).
-- 1 Classic Chocolate Cake (35.50) + 2 Blueberry Muffins (2 * 4.25 = 8.50) = 44.00. Let's adjust total amount.
-- Let's say 1 cake and 2 muffins. Total: 35.50 + 2 * 4.25 = 44.00

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 1, 35.50),
(1, 3, 2, 4.25);

-- Update the total_amount in the orders table to reflect the correct sum of order_items
UPDATE `orders` SET `total_amount` = 44.00 WHERE `id` = 1;


--
-- Dumping data for table `payments`
--
-- Let's add a payment for the order above.

INSERT INTO `payments` (`order_id`, `amount`, `payment_method`, `transaction_id`) VALUES
(1, 44.00, 'Credit Card', 'txn_123456789abcdefgh');

--
-- Dumping data for table `deliveries`
--
-- Let's create a delivery for the order, assigned to driver Mike Johnson (assuming user_id 4).

INSERT INTO `deliveries` (`order_id`, `driver_id`, `delivery_address`, `delivery_status`, `scheduled_at`, `delivered_at`) VALUES
(1, 4, '123 Main St, Anytown, USA', 'delivered', NOW() - INTERVAL 1 DAY, NOW() - INTERVAL 23 HOUR);
