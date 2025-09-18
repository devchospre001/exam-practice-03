<?php
require_once __DIR__ . "/../dao/ExamDao.php";

class ExamService
{
    protected $dao;

    public function __construct()
    {
        $this->dao = new ExamDao();
    }

    public function get_employee_by_id($employee_id)
    {
        if (!is_numeric($employee_id) || $employee_id <= 0) {
            throw new InvalidArgumentException("Invalid employee ID");

        }

        return $this->dao->get_employee_by_id($employee_id);
    }

    /** TODO
     * Implement service method used to get employees performance report
     */
    public function employees_performance_report()
    {
        return $this->dao->employees_performance_report();
    }

    /** TODO
     * Implement service method used to delete employee by id
     */
    public function delete_employee($employee_id)
    {
        if (!is_numeric($employee_id) || $employee_id <= 0) {
            throw new InvalidArgumentException("Invalid employee ID");
        }

        $this->dao->delete_employee($employee_id);
    }

    /** TODO
     * Implement service method used to edit employee data
     */
    public function edit_employee($employee_id, $data)
    {
        if (!is_numeric($employee_id) || $employee_id <= 0) {
            throw new InvalidArgumentException("Invalid employee ID");
        }

        if (empty($data['first_name']) || empty($data['last_name']) || empty($data['email'])) {
            throw new InvalidArgumentException("Missing required fields");
        }

        return $this->dao->edit_employee($employee_id, $data);
    }

    /** TODO
     * Implement service method used to get orders report
     */
    public function get_orders_report()
    {
        return $this->dao->get_orders_report();
    }

    /** TODO
     * Implement service method used to get all products in a single order
     */
    public function get_order_details($order_id)
    {
        if (!is_numeric($order_id) || $order_id <= 0) {
            throw new InvalidArgumentException("Invalid order ID");
        }

        return $this->dao->get_order_details($order_id);
    }
}