@extends('layouts.dashboard')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between">
            <div>
                <h4>Store Counter</h4>
            </div>
            <div class="position-relative" id="shopping-cart-container">
                <i class="fas fa-shopping-cart fa-2x" style="font-size: 2rem;cursor: pointer;"></i>
                <span id="total-orders-count" class="badge bg-primary rounded-pill position-absolute top-0 start-100 translate-middle" style="font-size: 0.75rem;cursor: pointer;">
                    0
                </span>
            </div>

        </div>
    </div>
    <div class="card-body">
        <form id="saveOrder">
            <div class="row">
                <div class="col-12 mb-4">
                    <label for="roombooking-select" class="mb-3">Select Room Booking:</label>
                    <select id="roombooking-select" class="form-control"></select>
                </div>

                <h3 class="mb-2 fw-bold">Store Category</h3>

                <hr>

                <div class="col-3 mt-2">
                    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <!-- Categories will be inserted here dynamically -->
                    </div>
                </div>
                <div class="col-9" style="border-left: 1px solid rgba(128, 128, 128, 0.3);">

                    <div class="mb-3">
                        <input type="text" id="search-input" class="form-control" placeholder="Search items...">
                    </div>

                    <div class="tab-content p-1" id="v-pills-tabContent">

                        the items os onm here

                    </div>
                </div>
            </div>


        </form>
    </div>
</div>

<div class="modal fade" id="ordersModal" tabindex="-1" aria-labelledby="ordersModalLabel" aria-hidden="true" data-bs-keyboard="false" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ordersModalLabel">Orders for Room Booking ID <span id="modal-room-booking-id"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table text-nowrap mb-0 table-centered table-hover w-100" id="dataTable">
                    <thead>
                        <tr>
                            <th class="text-start text-lg-start">Product Name</th>
                            <th class="text-start text-lg-start">Total Price</th>
                        </tr>
                    </thead>
                    <tbody id="orders-table-body">
                        <!-- Table rows will be inserted here dynamically -->
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {

        var orders = {};
        var roomBookingId;

        let table = $('#dataTable').DataTable({
            paging: false,
            lengthChange: false,
            searching: true,
            autoWidth: false,
            responsive: true,
            processing: true,
            ordering: false,
            info: false,
            language: {
                "lengthMenu": "Display _MENU_ records",
                "zeroRecords": "No matching records found",
                "infoEmpty": "No records available",
                "infoFiltered": "(filtered from _MAX_ total records)",
                "info": "Showing _START_ to _END_ of _TOTAL_ records",
                "search": "Search:",
                "paginate": {
                    "first": "First",
                    "last": "Last",
                    "next": "Next",
                    "previous": "Prev"
                },
            }
        });


        $('#roombooking-select').select2({
            placeholder: 'Select a Room Booking to charge items',
            ajax: {
                url: '/employee-dashboard/store-counter-api',
                processResults: function(data) {
                    return {
                        results: data.roombookings.map(function(booking) {
                            return {
                                id: booking.id,
                                text: `Booking ID: ${booking.id}, Room Number: ${booking.room.room_number}, Room Type: ${booking.room.room_type.name}`
                            };
                        })
                    };
                }
            }
        });

        $.ajax({
            url: '/employee-dashboard/store-counter-api',
            method: 'GET',
            success: function(response) {
                var storeitems = response.storeitems;
                var categories = {};

                // Group items by category
                storeitems.forEach(function(item) {
                    if (!categories[item.category]) {
                        categories[item.category] = [];
                    }
                    categories[item.category].push(item);
                });

                var tabListHtml = '';
                var tabContentHtml = '';

                Object.keys(categories).forEach(function(category, index) {
                    var isActive = index === 0 ? 'active' : '';
                    var categorySlug = category.toLowerCase().replace(/ /g, '-');

                    tabListHtml += '<a class="rounded-0 nav-link ' + isActive + '" id="v-pills-' + categorySlug + '-tab" data-bs-toggle="pill" href="#v-pills-' + categorySlug + '" role="tab" aria-controls="v-pills-' + categorySlug + '" aria-selected="' + (index === 0) + '" data-category="' + categorySlug + '">' + category + '</a>';
                    tabContentHtml += '<div class="tab-pane fade ' + (isActive ? 'show active' : '') + '" id="v-pills-' + categorySlug + '" role="tabpanel" aria-labelledby="v-pills-' + categorySlug + '-tab"></div>';
                });

                $('#v-pills-tab').html(tabListHtml);
                $('#v-pills-tabContent').html(tabContentHtml);

                // Fetch items for the active tab on page load
                var activeCategory = $('.nav-link.active').data('category');
                displayItems(activeCategory, categories);

                // Fetch items when a tab is clicked
                $(document).on('click', '.nav-link', function() {
                    var category = $(this).data('category');
                    displayItems(category, categories);
                });
            }
        });

        function displayItems(categorySlug, categories) {
            var items = categories[Object.keys(categories).find(cat => cat.toLowerCase().replace(/ /g, '-') === categorySlug)] || [];

            function renderItems(itemsToRender) {
                var html = '';

                if (itemsToRender.length === 0) {
                    html += '<p>No data found</p>';
                } else {
                    html += '<div class="row">';
                    itemsToRender.forEach(function(item) {
                        html += '<div class="col-md-4 mb-4">';
                        html += '<div class="card">';
                        html += '<div class="card-body">';
                        html += '<h4 class="card-title fw-bold">' + item.name + '</h4>';
                        html += '<p class="card-text">Price: &#8369; ' + item.price + '</p>';

                        if (item.total_in !== undefined && item.total_in !== null) {
                            html += '<p class="card-text">Quantity: ' + item.total_in + '</p>';
                        }

                        html += '<div class="form-group">';
                        if (item.category == 'Restaurant Food') {
                            html += '<input type="number" class="form-control" id="quantity-' + item.resto_id + '" placeholder="Input order qty">';
                        } else {
                            html += '<input type="number" class="form-control" id="quantity-' + item.id + '" placeholder="Input order qty">';
                        }
                        html += '</div>';
                        html += '</div>';
                        html += '<div class="card-footer">';
                        html += '<button type="button" class="btn btn-secondary btn-block add-to-order" data-id="' + (item.resto_id || item.id) + '"><i class="fas fa-plus"></i> Add to Order</button>';
                        html += '</div>';
                        html += '</div>';
                        html += '</div>';
                    });
                    html += '</div>'; // Close row
                }

                $('#v-pills-' + categorySlug).html(html);
            }

            // Initial render with all items
            renderItems(items);

            // Search functionality
            $('#search-input').off('input').on('input', function() {
                var searchTerm = $(this).val().toLowerCase();
                var filteredItems = items.filter(function(item) {
                    return item.name.toLowerCase().includes(searchTerm);
                });
                renderItems(filteredItems);
            });
        }

        // Add to Order button click handler
        $(document).on('click', '.add-to-order', function() {

            var button = $(this); // Reference to the clicked button using jQuery

            var itemId = button.data('id'); // Retrieve the 'data-id' attribute value from the clicked button

            button.prop('disabled', true); // Disable the clicked button to prevent multiple clicks

            var quantity = parseInt($('#quantity-' + itemId).val());

            if (isNaN(quantity) || quantity <= 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Opps',
                    text: 'Please enter a valid quantity.',
                    position: 'center',
                    timer: 3000,
                    showConfirmButton: false,
                    toast: true
                });
                return;
            }

            // Update orders object
            if (orders[itemId]) {
                orders[itemId] += quantity;
            } else {
                orders[itemId] = quantity;
            }


            // Save the order to database immediately
            saveOrderToDatabase();

            setTimeout(function() {
                button.prop('disabled', false);
            }, 3000);

        });

        $('#shopping-cart-container').on('click', function() {
            var roomBookingId = $('#roombooking-select').val(); // Get the selected room booking ID

            $('#modal-room-booking-id').text(roomBookingId);

            // Perform AJAX request to fetch orders based on room booking ID
            $.ajax({
                url: '/employee-dashboard/get-orders-by-room-booking',
                method: 'GET',
                data: {
                    room_booking_id: roomBookingId
                },
                success: function(response) {
                    // Handle success response
                    // console.log('Orders for room booking ID ' + roomBookingId + ':', response.orders);

                    // Build table rows with fetched orders data
                    var tableRows = '';
                    var orderIds = [];
                    var grandTotal = 0;
                    var totalItem = 0;

                    if (response.orders && response.orders.length > 0) {

                        response.orders.forEach(function(order) {
                            orderIds.push(order.id); // Collect order IDs
                            tableRows += '<tr>';
                            tableRows += '<td class="text-start text-lg-start">' + order.productName + ' <span class="badge bg-primary rounded-pill">x ' + order.quantity + '</span></td>';
                            tableRows += '<td class="text-start text-lg-start">' + order.totalPrice + '</td>';
                            tableRows += '</tr>';
                        });

                        tableRows += '<tr>';
                        tableRows += '<td class="text-start text-lg-start"><strong>Total Purchase Item: ' + response.totalQty + '</strong></td>';
                        tableRows += '<td class="text-start text-lg-start"><div class="d-flex justify-content-between"><div><strong style="position:relative;top:8px;">Grand Total: ' + response.grandTotal + '</strong></div><div><button id="process-order-btn" class="btn btn-success mx-1">Process Order</button><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button></div></div></td>';
                        tableRows += '</tr>';

                    }

                    grandTotal = response.grandTotal;
                    totalItem = response.totalQty;

                    // Inject the table rows into the modal body
                    $('#orders-table-body').html(tableRows);

                    table.clear().rows.add($(tableRows)).draw();

                    // Show the modal
                    $('#ordersModal').modal('show');

                    $('#process-order-btn').on('click', function() {
                        processOrder(orderIds, roomBookingId, grandTotal, totalItem);
                    });
                },
                error: function(xhr) {
                    // Handle error response
                    console.error('Error fetching orders:', xhr.responseText);
                    alert('Error fetching orders. Please try again.');
                }
            });
        });

        function processOrder(orderIds, roomBookingId, grandTotal, totalItem) {

            $('#process-order-btn').prop('disabled', true);

            var formData = {
                order_ids: orderIds,
                room_booking_id: roomBookingId,
                grand_total: grandTotal,
                total_item: totalItem
            };

            $.ajax({
                url: '/employee-dashboard/process-order',
                method: 'POST',
                data: formData,
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('X-CSRF-TOKEN', $('meta[name="csrf-token"]').attr('content'));
                },
                success: function(response) {

                    $('#process-order-btn').prop('disabled', false);
                    $('#ordersModal').modal('hide');
                    updateOrderCount(roomBookingId)

                    Swal.fire({
                        icon: 'success',
                        title: 'Success Order',
                        text: 'Order processed successfully!',
                        position: 'center',
                        timer: 3000,
                        showConfirmButton: false,
                        toast: true
                    });


                    $('#roombooking-select').val('').trigger('change');
                },
                error: function(xhr) {
                    alert('Error processing order. Please try again.');

                    Swal.fire({
                        icon: 'error',
                        title: 'Oppss, error',
                        text: 'Error processing order. Please try again.',
                        position: 'center',
                        timer: 3000,
                        showConfirmButton: false,
                        toast: true
                    });
                }
            });
        }

        // Function to update the order count display
        function updateOrderCount(roomBookingId) {

            $.ajax({
                url: '/employee-dashboard/get-total-orders',
                method: 'GET',
                data: {
                    room_booking_id: roomBookingId,
                },
                success: function(response) {

                    var totalOrders = response.total_orders;
                    $('#total-orders-count').text(totalOrders);

                    if (totalOrders > 0) {
                        animateOrderCountChange();
                    } else {
                        // Remove animate__infinite class when order count is 0
                        $('.fa-shopping-cart').removeClass('animate__infinite');
                        $('#total-orders-count').removeClass('animate__infinite');
                    }
                },
                error: function(xhr) {
                    console.error('Error fetching total orders:', xhr.responseText);
                }
            });
        }

        function animateOrderCountChange() {
            // Add animate__infinite class to animate both icon and badge
            $('.fa-shopping-cart').addClass('animate__infinite');
            $('#total-orders-count').addClass('animate__infinite');
        }

        // Function to save order to database
        function saveOrderToDatabase() {
            var roomBookingId = $('#roombooking-select').val();

            if (!roomBookingId) {

                Swal.fire({
                    icon: 'warning',
                    title: 'Opps',
                    text: 'Please select a room booking.',
                    position: 'center',
                    timer: 3000,
                    showConfirmButton: false,
                    toast: true
                });

                return;
            }

            var orderDetails = [];
            for (var itemId in orders) {
                if (orders.hasOwnProperty(itemId)) {
                    orderDetails.push({
                        store_item_id: itemId,
                        order_qty: orders[itemId]
                    });
                }
            }

            // Check if there are no items in the order
            if (orderDetails.length === 0) {

                Swal.fire({
                    icon: 'warning',
                    title: 'Opps',
                    text: 'Please add items to the order.',
                    position: 'center',
                    timer: 3000,
                    showConfirmButton: false,
                    toast: true
                });

                return;
            }

            $.ajax({
                url: '/employee-dashboard/save-order',
                method: 'POST',
                data: {
                    room_booking_id: roomBookingId,
                    orders: orderDetails,
                },
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('X-CSRF-TOKEN', $('meta[name="csrf-token"]').attr('content'));
                },
                success: function(response) {

                    Swal.fire({
                        icon: 'success',
                        title: 'Success Order Save',
                        text: 'Order saved successfully. Click the cart icon to process the order.',
                        position: 'center',
                        timer: 3000,
                        showConfirmButton: false,
                        toast: true
                    });

                    $('.add-to-order').prop('disabled', false);

                    // Clear orders and update order count
                    orders = {};
                    updateOrderCount(roomBookingId);

                    $('#saveOrder')[0].reset();
                    //$('#roombooking-select').val('').trigger('change');
                },
                error: function(xhr) {
                    alert('Error saving order: ' + xhr.responseText);
                }
            });
        }

        $('#roombooking-select').on('change', function() {
            roomBookingId = $(this).val();
            updateOrderCount(roomBookingId);
        });



    });
</script>
@endpush