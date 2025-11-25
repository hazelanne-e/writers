# Reservation Conflict Testing Guide

## How to Test the Fixed Reservation System

### Prerequisites
1. Ensure you have reservation services set up in your system
2. Have admin access to the reservations management page
3. Access to both the booking interface and admin interface

## Test Scenarios

### 1. Basic Seat Conflict Test

**Setup:**
1. Go to the booking page (`/book`)
2. Select a reservation service (e.g., "Writing Space")
3. Choose a specific date and time
4. Book seat "A1" with purpose "Test booking 1"

**Test:**
1. Try to book the same seat "A1" at the same date/time with a different user or same user
2. **Expected Result**: Should be blocked with error message

**Admin Verification:**
1. Go to Admin → Reservations
2. You should see the first reservation
3. Try to manually create another reservation for seat "A1" at the same time
4. **Expected Result**: Should show conflict warnings

### 2. Whole Room vs Individual Seat Conflict

**Setup:**
1. Book an individual seat (e.g., "B2") for a specific time slot

**Test:**
1. Try to book the "whole_room" for the same service, date, and time
2. **Expected Result**: Should be blocked because individual seats are already reserved

**Reverse Test:**
1. Book "whole_room" first
2. Try to book any individual seat at the same time
3. **Expected Result**: Should be blocked because whole room is reserved

### 3. Admin Interface Visual Testing

**What to Look For:**

1. **Conflict Alert:**
   - Set layout date/time to match conflicting reservations
   - Should see red alert box with detailed conflict information

2. **Visual Indicators:**
   - Conflicting reservations have red left border
   - Conflict badges appear next to seat information
   - Approve buttons turn orange for conflicting reservations

3. **Seat Map:**
   - Reserved seats show in red
   - Pending seats show in yellow
   - Available seats show in green

### 4. Approval Process Testing

**Setup:**
1. Create multiple pending reservations that conflict
2. Go to Admin → Reservations

**Test:**
1. Try to approve a reservation that conflicts with others
2. **Expected Result**: Should show warning dialog: "⚠️ WARNING: Approving this reservation will create schedule conflicts. Are you sure you want to proceed?"
3. Approve one reservation
4. The conflicting ones should still be visible with conflict indicators

### 5. Database Testing Scenarios

**Create Test Data:**
Run these scenarios to create test conflicts:

```sql
-- Insert test reservations (adjust IDs as needed)
INSERT INTO reservations (user_id, service_id, date, time, seat, approval_status, purpose, status) VALUES
(1, 1, '2024-12-20', '10:00:00', 'A1', 'pending', 'Test booking 1', 'active'),
(2, 1, '2024-12-20', '10:00:00', 'A1', 'pending', 'Test booking 2', 'active'),
(3, 1, '2024-12-20', '14:00:00', 'B1', 'approved', 'Test booking 3', 'active'),
(4, 1, '2024-12-20', '14:00:00', 'whole_room', 'pending', 'Test booking 4', 'active');
```

## Quick Testing Steps

### Step 1: Frontend Booking Test
1. Open `/book` in your browser
2. Select a reservation service
3. Try to book the same seat twice at the same time
4. Verify error messages appear

### Step 2: Admin Visual Test
1. Open `/admin/reservations`
2. Filter by a specific date with conflicts
3. Check for:
   - Red conflict alert at the top
   - Orange approve buttons
   - Conflict badges
   - Red row borders

### Step 3: Layout Visualization Test
1. In admin reservations, set layout date/time
2. Select a service with conflicts
3. Verify seat map shows conflicts correctly
4. Check conflict details in the alert

### Step 4: API Testing (Optional)
Use browser dev tools or Postman:

```javascript
// Test reservation creation API
fetch('/book', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({
        service_id: 1,
        schedule_date: '2024-12-20',
        schedule_time: '10:00',
        seat: 'A1',
        purpose: 'Test conflict'
    })
})
```

## Expected Behavior Summary

✅ **Should Work:**
- Booking different seats at same time
- Booking same seat at different times
- Different services at same time/seat

❌ **Should Be Blocked:**
- Same seat, same time, same service
- Whole room when individual seats exist
- Individual seats when whole room is booked

## Troubleshooting

**If conflicts aren't detected:**
1. Check browser console for JavaScript errors
2. Verify reservation data exists in database
3. Ensure service_id matches between reservations
4. Check date/time formats are consistent

**If visual indicators don't appear:**
1. Hard refresh the page (Ctrl+F5)
2. Check if reservations have 'pending' or 'approved' status
3. Verify the layout date/time matches reservation date/time

**If backend validation fails:**
1. Check Laravel logs for errors
2. Verify database connection
3. Ensure validation methods are being called
