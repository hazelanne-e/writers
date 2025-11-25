# WRITERS Email Notification System

## Overview

The WRITERS email notification system provides comprehensive email notifications for all major system events, including user account management, reservations, appointments, feedback collection, resource requests, and system notifications.

## Features

### 1. User Account & Authentication
- **Account Registration**: Welcome email with verification link
- **Password Reset**: Secure password reset with time-limited link
- **Account Activation/Deactivation**: Admin-triggered account status changes

### 2. Reservations (Writing Space / Meeting Room)
- **Confirmation**: Automatic confirmation after successful reservation
- **Approval/Denial**: Admin approval or rejection with reason
- **Reminder**: 24-hour and 2-hour reminders before reservation
- **Cancellation**: Notification when reservation is cancelled

### 3. Appointments & Consultations
- **Confirmation**: Client confirmation after successful booking
- **Consultant Assignment**: Notification to consultant when assigned
- **Reminder**: 24-hour and 2-hour reminders before appointment
- **Reschedule/Cancellation**: Notifications for status changes

### 4. Feedback Collection
- **Feedback Request**: Automatic request after session completion
- **Feedback Required**: Blocking notification when trying to book without completing feedback

### 5. Resource & Asset Requests
- **Confirmation**: Acknowledgment of request submission
- **Approval/Denial**: Admin decision with instructions or reason

### 6. System Notifications
- **Policy Violation**: Booking restrictions after excessive cancellations
- **Schedule Updates**: Notifications to admins/consultants about availability changes
- **Announcements**: System-wide announcements for events, closures, etc.

## File Structure

```
app/
├── Notifications/
│   ├── AccountRegistration.php
│   ├── PasswordReset.php
│   ├── AccountActivation.php
│   ├── ReservationConfirmation.php
│   ├── ReservationApproval.php
│   ├── ReservationReminder.php
│   ├── ReservationCancellation.php
│   ├── AppointmentConfirmation.php
│   ├── ConsultantAssignment.php
│   ├── AppointmentReminder.php
│   ├── AppointmentReschedule.php
│   ├── FeedbackRequest.php
│   ├── FeedbackRequired.php
│   ├── ResourceRequestConfirmation.php
│   ├── ResourceRequestApproval.php
│   ├── PolicyViolation.php
│   ├── ScheduleUpdate.php
│   └── SystemAnnouncement.php
├── Services/
│   └── EmailNotificationService.php
├── Console/
│   └── Commands/
│       ├── SendAppointmentReminders.php
│       ├── SendReservationReminders.php
│       └── SendFeedbackRequests.php
└── Http/
    └── Middleware/
        └── CheckPendingFeedback.php

resources/
└── views/
    └── emails/
        ├── base.blade.php
        ├── appointment-confirmation.blade.php
        ├── reservation-confirmation.blade.php
        └── feedback-request.blade.php
```

## Usage

### Sending Notifications

```php
use App\Services\EmailNotificationService;

// Inject the service
public function __construct(EmailNotificationService $emailService)
{
    $this->emailService = $emailService;
}

// Send appointment confirmation
$this->emailService->sendAppointmentConfirmation($appointment);

// Send reservation reminder
$this->emailService->sendReservationReminder($reservation);

// Send feedback request
$this->emailService->sendFeedbackRequest($user, 'appointment', $appointment, $feedbackUrl);
```

### Scheduled Commands

The system includes automated scheduled commands:

```bash
# Send appointment reminders (24 hours before)
php artisan email:send-appointment-reminders --hours=24

# Send reservation reminders (2 hours before)
php artisan email:send-reservation-reminders --hours=2

# Send feedback requests (1 day after completion)
php artisan email:send-feedback-requests --days=1
```

### Scheduling

Commands are automatically scheduled in `app/Console/Kernel.php`:

- **Appointment Reminders**: 24h and 2h before appointment
- **Reservation Reminders**: 24h and 2h before reservation
- **Feedback Requests**: 1 day and 3 days after completion

## Email Templates

### HTML Templates
- **Base Template**: `resources/views/emails/base.blade.php`
- **Appointment Confirmation**: `resources/views/emails/appointment-confirmation.blade.php`
- **Reservation Confirmation**: `resources/views/emails/reservation-confirmation.blade.php`
- **Feedback Request**: `resources/views/emails/feedback-request.blade.php`

### Template Features
- Responsive design for mobile and desktop
- Role-based styling
- Professional branding
- Clear call-to-action buttons
- Detailed information sections

## Configuration

### Service Provider
The `EmailNotificationServiceProvider` is registered in `bootstrap/providers.php` to make the service available throughout the application.

### Middleware
The `CheckPendingFeedback` middleware can be applied to routes to prevent new bookings when feedback is pending.

## Email Subject Lines

### User Account & Authentication
- "Welcome to WRITERS – Verify Your Account"
- "Reset Your WRITERS Password"
- "Your WRITERS Account Has Been [Activated/Deactivated]"

### Reservations
- "Reservation Confirmed – [Date/Time]"
- "Reservation [Approved/Denied] – [Date/Time]"
- "Reminder – Your Reservation Tomorrow"
- "Reservation Canceled – [Date/Time]"

### Appointments
- "Appointment Confirmed with [Consultant Name] – [Date/Time]"
- "New Appointment Assigned – [Client Name], [Date/Time]"
- "Reminder – Appointment Tomorrow with [Consultant Name]"
- "Appointment [Rescheduled/Canceled] – [Date/Time]"

### Feedback
- "Share Your Feedback on Your WRITERS Session"
- "Feedback Required – Complete Before New Bookings"

### System Notifications
- "Booking Restricted – WRITERS Policy Notice"
- "Schedule Update – New Seat/Availability Added"
- "[Workshop/Event/Announcement Title]"

## Error Handling

All email sending operations include comprehensive error handling:
- Logging of successful sends
- Error logging with detailed messages
- Graceful failure handling
- No interruption of main application flow

## Testing

To test the email system:

1. **Manual Testing**: Use the service methods in controllers
2. **Scheduled Testing**: Run the console commands manually
3. **Queue Testing**: Ensure queue workers are running for queued notifications

## Queue Configuration

All notifications implement `ShouldQueue` for better performance:
- Emails are queued for background processing
- Prevents blocking of user requests
- Allows for retry logic on failures

## Future Enhancements

Potential improvements:
- Email preferences per user
- SMS notifications integration
- Push notifications
- Email analytics and tracking
- A/B testing for email templates
- Multi-language support

## Maintenance

### Monitoring
- Check Laravel logs for email sending errors
- Monitor queue status for queued notifications
- Verify scheduled commands are running

### Updates
- Email templates can be updated in `resources/views/emails/`
- Notification classes can be extended for new features
- New notification types can be added following the existing pattern

## Support

For issues with the email notification system:
1. Check Laravel logs for error messages
2. Verify mail configuration in `.env`
3. Ensure queue workers are running
4. Check scheduled command execution
