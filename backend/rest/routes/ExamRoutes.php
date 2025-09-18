<?php

$service = Flight::examService();

Flight::route('GET /employees/performance', function () use ($service) {
    /** TODO
     * This endpoint returns performance report for every employee.
     * It should return array of all employees where every element
     * in array should have following properties
     *   `id` -> employeeNumber of the employee
     *   `full_name` -> concatenated firstName and lastName of the employee
     *   `email` -> email of the employee
     *   `total` -> total amount of money earned for every employee.
     *              aggregated amount from payments table for every employee
     * This endpoint should return output in JSON format
     * 10 points
     */

    try {
        $report = $service->employees_performance_report();
        Flight::json($report);
    } catch (Exception $e) {
        Flight::json(['message' => $e->getMessage()], 500);
    }
});

Flight::route('DELETE /employee/delete/@employee_id', function ($employee_id) use ($service) {
    /** TODO
     * This endpoint should delete the employee from database with provided id.
     * This endpoint should return output in JSON format that contains only 
     * `message` property that indicates that process went successfully.
     * 5 points
     */

    try {
        $service->delete_employee($employee_id);
        Flight::json(["message" => "Employee deleted successfully!"]);
    } catch (Exception $e) {
        Flight::json(['message' => $e->getMessage()], 500);
    }
});

Flight::route('GET /emp/@employee_id', function ($employee_id) use ($service) {
    try {
        $emp = $service->get_employee_by_id($employee_id);
        Flight::json($emp);
    } catch (Exception $e) {
        Flight::json(['message' => $e->getMessage()], 500);
    }
});


Flight::route('PUT /employee/edit/@employee_id', function ($employee_id) use ($service) {
    /** TODO
     * This endpoint should save edited employee to the database.
     * The data that will come from the form (if you don't change
     * the template form) has following properties
     *   `first_name` -> first name of the employee
     *   `last_name` -> last name of the employee
     *   `email` -> email of the employee
     * This endpoint should return the edited customer in JSON format
     * 10 points
     */
    $data = json_decode(file_get_contents('php://input'), true);

    try {
        $updatedEmployee = $service->edit_employee($employee_id, $data);

        Flight::json($updatedEmployee);
    } catch (Exception $e) {
        Flight::json(['message' => $e->getMessage()], 500);
    }
});

Flight::route('GET /orders/report', function () use ($service) {
    /** TODO
     * This endpoint should return the report for every order in the database.
     * For every order we need the amount of money spent for the order. In order
     * to get total money for every order quantityOrdered should be multiplied 
     * with priceEach from the orderdetails table. The data should be summarized
     * in order to get accurate report. Every item returned should 
     * have following properties:
     *   `details` -> the html code needed on the frontend. Refer to `orders.html` page
     *   `order_number` -> orderNumber of the order
     *   `total_amount` -> aggregated amount of money spent per order
     * This endpoint should return output in JSON format
     * 10 points
     */

    try {
        $orders = $service->get_orders_report();

        Flight::json($orders);
    } catch (Exception $e) {
        Flight::json(["message" => $e->getMessage()], 500);
    }
});

Flight::route('GET /order/details/@order_id', function ($order_id) use ($service) {
    /** TODO
     * This endpoint should return the array of all products in a single 
     * order with the provided id. Every food returned should have 
     * following properties:
     *   `product_name` -> productName from the database
     *   `quantity` -> quantity from the orderdetails table
     *   `price_each` -> priceEach from the orderdetails table
     * This endpoint should return output in JSON format
     * 10 points
     */
    try {
        $orderDetailsById = $service->get_order_details($order_id);

        Flight::json($orderDetailsById);
    } catch (Exception $e) {
        Flight::json(["message" => $e->getMessage()], 500);
    }
});
