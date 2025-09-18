var EmployeesService = {
  get_employees_performance: function () {
    RestClient.get('/employees/performance', function (res) {
      const tbody = $('#employee-performance tbody');
      tbody.empty();

      res.forEach(function (employee) {
        const tr = `
            <tr>
              <td class="text-center">
                <div class="btn-group" role="group">
                  <button
                    type="button"
                    class="btn btn-warning edit-btn"
                    data-id=${employee.id}
                  >
                    Edit
                  </button>
                  <button
                    type="button"
                    class="btn btn-danger delete-btn"
                    data-id=${employee.id}
                  >
                    Delete
                  </button>
                </div>
              </td>
              <td>${employee.full_name}</td>
              <td>${employee.email}</td>
              <td>${employee.total}</td>
            </tr>
          `;

        tbody.append(tr);
      })

      $('.edit-btn').click(function () {
        const id = $(this).data('id');
        EmployeesService.edit_employee(id);
      })

      $('.delete-btn').click(function () {
        const id = $(this).data("id");
        EmployeesService.delete_employee(id);
      })

    }, function (jqXHR) { })
  },
  delete_employee: function (employee_id) {
    if (
      confirm(
        "Do you want to delete employee with the id " + employee_id + "?"
      ) == true
    ) {
      RestClient.delete('/employee/delete/' + employee_id, function () {
        alert('Employee has been deleted successfully.');
        EmployeesService.get_employees_performance();
      }, function () { })
    }
  },
  edit_employee: function (employee_id) {
    RestClient.get('/emp/' + employee_id, function (res) {
      $("#edit-employee-modal").modal("show");
      $("#edit-employee-modal input[name='employeeNumber']").val(res.employeeNumber);
      $("#edit-employee-modal input[name='firstName']").val(res.firstName);
      $("#edit-employee-modal input[name='lastName']").val(res.lastName);
      $("#edit-employee-modal input[name='email']").val(res.email);
    }, function (jqXHR) { })
  },
  save_employee: function () {
    const id = $("#edit-employee-modal input[name='employeeNumber']").val();

    const data = {
      first_name: $("#edit-employee-modal input[name='firstName']").val(),
      last_name: $("#edit-employee-modal input[name='lastName']").val(),
      email: $("#edit-employee-modal input[name='email']").val()
    }

    if (!data.first_name || !data.last_name || !data.email) {
      return;
    }


    RestClient.put('/employee/edit/' + id, data, function () {
      $("#edit-employee-modal").modal("hide");
      EmployeesService.get_employees_performance();
      toastr.success("Employee updated successfully");
    }, function (jqXHR) {
      toastr.error(jqXHR.responseJSON?.message || "Failed to update employee");

    })
  }
}