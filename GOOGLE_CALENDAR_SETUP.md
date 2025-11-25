# Google Calendar API Integration Setup Guide

This guide will help you set up Google Calendar API integration for your Laravel application to enable automatic appointment notifications and Google Meet link creation.

## Prerequisites

- Google Cloud Console account
- Laravel application with Google API client library installed
- Valid Google account with Calendar access

## Step 1: Google Cloud Console Setup

### 1.1 Create a New Project
1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Click "Select a project" → "New Project"
3. Enter a project name (e.g., "Writers Appointments")
4. Click "Create"

### 1.2 Enable Google Calendar API
1. In the left sidebar, click "APIs & Services" → "Library"
2. Search for "Google Calendar API"
3. Click on "Google Calendar API"
4. Click "Enable"

### 1.3 Create OAuth 2.0 Credentials
1. Go to "APIs & Services" → "Credentials"
2. Click "Create Credentials" → "OAuth 2.0 Client IDs"
3. If prompted, configure the OAuth consent screen:
   - User Type: External
   - App name: Your app name
   - User support email: Your email
   - Developer contact information: Your email
4. Click "Save and Continue" through the remaining steps
5. Back to credentials, click "Create Credentials" → "OAuth 2.0 Client IDs"
6. Application type: Web application
7. Name: "Writers Appointments Web Client"
8. Authorized redirect URIs: `http://localhost:8000/google-calendar/callback` (for development)
9. Click "Create"
10. Note down your Client ID and Client Secret

## Step 2: Environment Configuration

Add the following variables to your `.env` file:

```env
# Google Calendar API Configuration
GOOGLE_CLIENT_ID=your_google_client_id_here
GOOGLE_CLIENT_SECRET=your_google_client_secret_here
GOOGLE_REDIRECT_URI=http://localhost:8000/google-calendar/callback
GOOGLE_CALENDAR_ID=primary
GOOGLE_ENABLE_MEET=true
GOOGLE_MEETING_DURATION=60

# Application Timezone
APP_TIMEZONE=UTC
```

**For Production:**
- Update `GOOGLE_REDIRECT_URI` to your production domain
- Consider using environment-specific calendar IDs
- Set appropriate timezone

## Step 3: Database Migration

Run the migration to add Google Calendar fields:

```bash
php artisan migrate
```

This will add the following fields to your appointments table:
- `google_calendar_event_id` - Stores the Google Calendar event ID
- `google_meet_link` - Stores the Google Meet link for online appointments
- `google_calendar_synced_at` - Timestamp of last sync
- `appointment_type` - Type of appointment (in-person/online)

## Step 4: Testing the Integration

### 4.1 Connect Google Calendar
1. Navigate to your application
2. Look for the Google Calendar Integration component
3. Click "Connect Google Calendar"
4. Authorize your application in Google
5. You'll be redirected back with a success message

### 4.2 Sync Appointments
1. Create or select an existing appointment
2. Set `appointment_type` to "online" for Google Meet integration
3. Click "Sync" to create/update the Google Calendar event
4. Check your Google Calendar to see the synced appointment

### 4.3 Verify Google Meet Links
- For online appointments, Google Meet links will be automatically generated
- The link will be stored in the `google_meet_link` field
- Users can click the link to join the meeting

## Step 5: Features Overview

### Automatic Notifications
- Email notifications sent 24 hours before appointment
- Popup reminders 30 minutes before appointment
- Both client and consultant receive notifications

### Google Meet Integration
- Automatic Google Meet link creation for online appointments
- Conference data automatically added to calendar events
- One-click access to join meetings

### Appointment Synchronization
- Real-time sync between your app and Google Calendar
- Automatic updates when appointments are modified
- Support for both creation and updates

## Step 6: Troubleshooting

### Common Issues

#### 1. "Invalid Credentials" Error
- Verify your Client ID and Client Secret in `.env`
- Ensure the redirect URI matches exactly
- Check that the Google Calendar API is enabled

#### 2. "Access Denied" Error
- Verify the OAuth consent screen is configured
- Check that the required scopes are included
- Ensure the user has granted necessary permissions

#### 3. "Calendar Not Found" Error
- Verify the `GOOGLE_CALENDAR_ID` in your `.env`
- Use "primary" for the main calendar
- Check that the user has access to the specified calendar

#### 4. Google Meet Not Working
- Ensure `GOOGLE_ENABLE_MEET=true` in `.env`
- Verify the appointment type is set to "online"
- Check that the user has Google Meet enabled

### Debug Mode

Enable debug logging by adding to your `.env`:

```env
LOG_LEVEL=debug
```

Check the Laravel logs in `storage/logs/laravel.log` for detailed error information.

## Step 7: Production Considerations

### Security
- Store sensitive credentials securely
- Use environment variables for all API keys
- Implement proper access controls
- Consider using service accounts for server-to-server communication

### Performance
- Implement caching for Google Calendar tokens
- Use queues for background synchronization
- Monitor API usage and quotas
- Implement rate limiting if needed

### Monitoring
- Set up logging for all Google Calendar operations
- Monitor API quota usage
- Track sync success/failure rates
- Set up alerts for critical failures

## Step 8: Advanced Configuration

### Custom Meeting Duration
Set different durations for different services:

```php
// In your service configuration
'meeting_durations' => [
    'consultation' => 30,
    'review' => 60,
    'workshop' => 120,
]
```

### Multiple Calendar Support
Configure different calendars for different user types:

```php
// In your service
public function getCalendarId($userType)
{
    return config("google-calendar.calendars.{$userType}", 'primary');
}
```

### Custom Reminder Settings
Modify reminder timing and methods:

```php
// In GoogleCalendarService
$event->setReminders([
    'useDefault' => false,
    'overrides' => [
        ['method' => 'email', 'minutes' => 24 * 60], // 1 day
        ['method' => 'popup', 'minutes' => 15],      // 15 minutes
        ['method' => 'sms', 'minutes' => 5],         // 5 minutes
    ],
]);
```

## Support

If you encounter issues:

1. Check the Laravel logs (`storage/logs/laravel.log`)
2. Verify your Google Cloud Console configuration
3. Test with a simple appointment first
4. Ensure all required packages are installed
5. Check that your `.env` configuration is correct

## API Quotas and Limits

- Google Calendar API: 1,000,000,000 queries per day
- Google Meet: No specific API quotas
- OAuth tokens: Refresh tokens don't expire unless revoked
- Rate limiting: 1000 requests per 100 seconds per user

Monitor your usage in the Google Cloud Console under "APIs & Services" → "Quotas".


