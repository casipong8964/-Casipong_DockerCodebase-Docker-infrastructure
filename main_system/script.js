// script.js — Harbor & Key Hotel Booking System

// When a staff member is picked from the dropdown, also stash their
// name in a hidden field so read.php can display it without another
// API call.
function setStaffName(selectEl) {
  var hidden = document.getElementById('assigned_staff_name');
  var chosen = selectEl.options[selectEl.selectedIndex];
  if (!hidden) return;
  hidden.value = chosen && chosen.dataset.name ? chosen.dataset.name : '';
}

// Confirm before deleting a booking.
function confirmDelete(event, guestName) {
  var ok = window.confirm('Delete the booking for "' + guestName + '"? This cannot be undone.');
  if (!ok) event.preventDefault();
  return ok;
}

// Keep check-out date always after check-in date.
document.addEventListener('DOMContentLoaded', function () {
  var checkin = document.getElementById('checkin_date');
  var checkout = document.getElementById('checkout_date');

  if (checkin && checkout) {
    var syncMin = function () {
      if (checkin.value) checkout.min = checkin.value;
    };
    checkin.addEventListener('change', syncMin);
    syncMin();
  }
});
