MEDICARE DELIVERY PERSON - MVC VERSION

1. INSTALL
- Copy the WT folder into XAMPP/htdocs.
- Start Apache and MySQL from XAMPP.
- Open http://localhost/phpmyadmin
- Import database.sql.
- Open http://localhost/WT/index.php

2. MVC STRUCTURE
- index.php: single entry point; selects the controller action.
- controllers/DeliveryController.php: reads the request, calls the model and loads a view.
- models/Delivery.php: all delivery-related database queries and data operations.
- views/queue.php: today's delivery queue screen.
- views/details.php: delivery details screen.
- views/confirm.php: OTP confirmation screen.
- config/db.php: database connection.
- style.css: original project styling.
- script.js: browser interactions and AJAX request.

3. AJAX AND JSON
- The refresh icon on the queue page calls refreshQueueSummary() in script.js.
- fetch() sends a request to index.php?action=queueSummary.
- DeliveryController returns the summary using json_encode() and an application/json response header.
- JavaScript reads response.json() and updates the assigned/shipping/delivered counts without reloading the page.

4. COOKIE
- When a rider opens a delivery details page, DeliveryController stores that delivery id in the last_delivery_id cookie for 30 days.
- The queue page reads that cookie and displays a "Continue last viewed delivery" link.
- The cookie is only a convenience feature; it is not used for authentication or permission checks.

5. IMPORTANT
- The project keeps the original deliveryman session fallback (deliveryman_id = 1) because the supplied ZIP has no rider login page.
- For a real login system, set $_SESSION['deliveryman_id'] after successful login and remove the fallback.
- Database credentials are in config/db.php.
- Old delivery_details.php and confirm_delivery.php URLs redirect to the MVC routes for compatibility.

6. COURSE-MATERIAL NOTE
The supplied MVC note and Week 11 MySQL slides show plain PHP MVC, controller/model/view separation, and prepared SQL statements. The supplied files do not include the Week 10 Cookies/Sessions or Week 12 JSON/AJAX lecture examples. The small AJAX/JSON and cookie features above are therefore implemented using standard PHP and JavaScript patterns; compare them with those lecture files if your instructor requires exact classroom syntax.
