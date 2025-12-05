<?php
// Include header, sidebar, navbar
include "inc/header.php";
include "inc/sidebar.php";
include "inc/navbar.php";

// Check which page to load
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

switch ($page) {
    case 'hostel':
        include "pages/hostel.php";
        break;
    case 'floor':
        include "pages/floor.php";
        break;
    case 'room':
        include "pages/room.php";
        break;
    case 'student':
        include "pages/student.php";
        break;
    case 'room_assignment':
        include "pages/room_assignment.php";
        break;
    case 'student_fees':
        include "pages/student_fees.php";
        break;
    case 'booking':
        include "pages/booking.php";
        break;
    case 'fees_structure':
        include "pages/fees_structure.php";
        break;
    case 'transaction':
        include "pages/transaction.php";
        break;
    case 'categories':
        include "pages/categories.php";
        break;
    case 'student_form':
        include "pages/student_form.php";
        break;
    case 'expensive_details':
        include "pages/expensive_details.php";
        break;
    case 'total_expense':
        include "pages/total_expense.php";
        break;
    default:
        include "inc/dashboard_cards.php"; // default dashboard
        break;
}

// Include footer
include "inc/footer.php";
