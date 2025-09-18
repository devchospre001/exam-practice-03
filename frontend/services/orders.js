var OrdersService = {
    get_orders_report: function () {
        RestClient.get('/orders/report', function (res) {
            const tbody = $("#order-details tbody");
            tbody.empty();

            res.forEach(function (order) {
                const tr = `
                    <tr data-order-id=${order.order_number}>
                        <td class="text-center">
                            <button
                                type="button"
                                class="btn btn-success details"
                                data-bs-toggle="modal"
                                data-bs-target="#order-details-modal"
                                data-bs-id=${order.order_number}
                                data-id=${order.order_number}
                                >
                                Details
                            </button>
                        </td>
                        <td>${order.order_number}</td>
                        <td>${order.total_amount}</td>
                    </tr>
                `;

                tbody.append(tr);
            })

            $('.details').click(function () {
                const id = $(this).data("bs-id")
                console.log(id);
                OrdersService.get_order_details(id);
            });


            if ($.fn.DataTable.isDataTable("#order-details")) {
                $("#order-details").DataTable().destroy();
            }
            $("#order-details").DataTable();

            $(".details").click(function () {
                const orderId = $(this).data("order-id");
                OrdersService.get_order_details(orderId);
            });
        }, function (jqXHR) {
        })
    },
    get_order_details: function ($order_id) {
        RestClient.get('/order/details/' + $order_id, function (res) {
            const tbody = $('#order-details-modal tbody');
            tbody.empty();

            let total = 0;

            res.forEach(function (order, index) {
                total += order.quantity_ordered * order.price_each;
                const tr = `
                    <tr>
                        <th scope="row">${index + 1}</th>
                        <td>${order.product_name}</td>
                        <td>${order.quantity_ordered}</td>
                        <td>${order.price_each}</td>
                    </tr>
                `

                tbody.append(tr);
            })

            const totalRow = `
                <tr>
                    <td colspan="3"><strong>Total Bill</strong></td>
                    <td>${total}</td>
                </tr>
            `;

            tbody.append(totalRow);

        }, function (jqXHR) { })
    }
}
