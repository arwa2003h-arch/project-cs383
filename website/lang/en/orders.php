<?php

// Orders pages (Mariah)
return [
    // titles
    'my_orders'        => 'My Orders',
    'my_orders_sub'    => 'Track your laundry orders and see their status',
    'manage_title'     => 'Manage Orders',
    'manage_sub'       => 'See all customer orders, update their status and fix the number of items',
    'new_order'        => 'New Order',
    'new_order_sub'    => 'Choose your service and we will take care of the rest',
    'edit_order'       => 'Edit Order #:id',

    // cards
    'total_orders'     => 'Total Orders',

    // table
    'customer'         => 'Customer',
    'service'          => 'Service',
    'items'            => 'Items',
    'total'            => 'Total',
    'status'           => 'Status',
    'actions'          => 'Actions',
    'change_status'    => 'Change Status',
    'date'             => 'Date',
    'no_orders'        => 'No orders yet',
    'no_orders_found'  => 'No orders found',
    'sar'              => 'SAR',

    // form
    'number_of_items'  => 'Number of items',
    'choose_service'   => 'Choose a service',
    'no_services'      => 'No services available right now.',
    'save_order'       => 'Save Order',
    'save_changes'     => 'Save Changes',
    'back'             => 'Back',
    'edit'             => 'Edit',
    'cancel'           => 'Cancel',
    'update'           => 'Update',
    'filter'           => 'Filter',
    'all_statuses'     => 'All statuses',
    'confirm_cancel'   => 'Are you sure you want to cancel this order?',
    'only_pending_note'=> 'You can edit or cancel an order only while it is Pending.',

    // statuses
    'statuses' => [
        'Pending'          => 'Pending',
        'In Progress'      => 'In Progress',
        'Ready for Pickup' => 'Ready for Pickup',
        'Completed'        => 'Completed',
        'Cancelled'        => 'Cancelled',
    ],

    // messages
    'created'           => 'Order created successfully.',
    'updated'           => 'Order updated successfully.',
    'cancelled'         => 'Order cancelled.',
    'status_updated'    => 'Order updated.',
    'failed'            => 'Something went wrong. Try again.',
    'create_failed'     => 'Could not create the order.',
    'update_failed'     => 'Could not update the order.',
    'cancel_failed'     => 'Could not cancel the order.',
    'status_failed'     => 'Could not update the status.',
    'not_found'         => 'Order not found.',
    'only_pending_edit' => 'Only pending orders can be edited.',
    'service_down'      => 'The order service is not available right now. Try again later.',
    'session_expired'   => 'Your session expired. Please log in again.',
    'not_allowed'       => 'You are not allowed to do this.',
    'login_first'       => 'Please log in first.',
];
