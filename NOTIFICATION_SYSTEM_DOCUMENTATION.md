# Unified Notification System Documentation

## Overview

This document describes the comprehensive notification system implemented to replace all browser dialog boxes (`alert()`, `confirm()`, `prompt()`) across the entire application. The system provides a consistent, user-friendly experience with modern UI components that support both desktop and mobile devices.

## System Components

### 1. Core Components

#### NotificationSystem.vue
- **Location**: `resources/js/components/ui/NotificationSystem.vue`
- **Purpose**: Displays toast notifications for success, error, warning, and info messages
- **Features**:
  - Non-intrusive toast notifications
  - Auto-dismiss with configurable duration
  - Action buttons support
  - Dark mode support
  - Responsive design
  - Smooth animations

#### GlobalConfirmationDialog.vue
- **Location**: `resources/js/components/ui/GlobalConfirmationDialog.vue`
- **Purpose**: Replaces browser `confirm()` dialogs with styled modal dialogs
- **Features**:
  - Multiple dialog types (warning, danger, info, success)
  - Customizable button text
  - Loading states
  - Keyboard navigation support

#### GlobalInputDialog.vue
- **Location**: `resources/js/components/ui/GlobalInputDialog.vue`
- **Purpose**: Replaces browser `prompt()` dialogs with styled input modals
- **Features**:
  - Input validation
  - Multiple input types (text, password, email, number)
  - Customizable placeholders
  - Real-time validation feedback

### 2. Service Layer

#### useNotifications.ts
- **Location**: `resources/js/composables/useNotifications.ts`
- **Purpose**: Vue composable for managing notifications and dialogs
- **Exports**:
  - `useNotifications()`: For toast notifications
  - `useConfirmations()`: For confirmation dialogs
  - `useInputPrompts()`: For input dialogs

#### notifications.ts Utility
- **Location**: `resources/js/utils/notifications.ts`
- **Purpose**: Global utility functions for easy notification access
- **Functions**:
  - `showSuccess()`, `showError()`, `showWarning()`, `showInfo()`
  - `showConfirmation()`, `showInput()`
  - Specialized functions: `showDeleteConfirmation()`, `showUrlInput()`, etc.

## Integration

### App Layout Integration
The notification system is integrated into the main application layout:

```vue
<!-- resources/js/layouts/AppLayout.vue -->
<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <slot />
        
        <!-- Modern notification system -->
        <NotificationSystem />
        
        <!-- Global dialogs -->
        <GlobalConfirmationDialog />
        <GlobalInputDialog />
    </AppLayout>
</template>
```

### Global Access
The system is available globally through the `window` object:

```javascript
// Toast notifications
window.notify.success('Success', 'Operation completed successfully');
window.notify.error('Error', 'Something went wrong');
window.notify.warning('Warning', 'Please check your input');
window.notify.info('Info', 'Additional information');

// Confirmation dialogs
const confirmed = await window.confirmDialog({
    title: 'Confirm Action',
    message: 'Are you sure you want to proceed?',
    type: 'warning',
    confirmText: 'Yes',
    cancelText: 'No'
});

// Input dialogs
const input = await window.promptDialog({
    title: 'Enter Value',
    message: 'Please provide the required information:',
    placeholder: 'Enter text here',
    validation: (value) => value.trim() ? null : 'Value is required'
});
```

## Usage Examples

### 1. Toast Notifications

#### Basic Usage
```javascript
// Success notification
if (typeof window !== 'undefined' && window.notify) {
    window.notify.success('Success', 'Data saved successfully');
}

// Error notification
if (typeof window !== 'undefined' && window.notify) {
    window.notify.error('Error', 'Failed to save data. Please try again.');
}

// Warning notification
if (typeof window !== 'undefined' && window.notify) {
    window.notify.warning('Warning', 'This action cannot be undone.');
}

// Info notification
if (typeof window !== 'undefined' && window.notify) {
    window.notify.info('Info', 'Your session will expire in 5 minutes.');
}
```

#### Advanced Usage with Actions
```javascript
window.notify.success('Upload Complete', 'File uploaded successfully', {
    actions: [
        {
            label: 'View',
            action: () => router.visit('/files'),
            variant: 'primary'
        },
        {
            label: 'Dismiss',
            action: () => {},
            variant: 'secondary'
        }
    ],
    persistent: true
});
```

### 2. Confirmation Dialogs

#### Basic Confirmation
```javascript
const confirmed = await window.confirmDialog({
    title: 'Delete Item',
    message: 'Are you sure you want to delete this item?',
    type: 'danger',
    confirmText: 'Delete',
    cancelText: 'Cancel'
});

if (confirmed) {
    // Proceed with deletion
    deleteItem();
}
```

#### Warning Confirmation
```javascript
const proceed = await window.confirmDialog({
    title: 'Unsaved Changes',
    message: 'You have unsaved changes. Are you sure you want to leave?',
    type: 'warning',
    confirmText: 'Leave',
    cancelText: 'Stay'
});
```

### 3. Input Dialogs

#### Basic Input
```javascript
const url = await window.promptDialog({
    title: 'Insert Link',
    message: 'Enter the URL you want to link to:',
    placeholder: 'https://example.com',
    confirmText: 'Insert',
    cancelText: 'Cancel'
});

if (url) {
    insertLink(url);
}
```

#### Input with Validation
```javascript
const email = await window.promptDialog({
    title: 'Enter Email',
    message: 'Please provide your email address:',
    inputType: 'email',
    placeholder: 'user@example.com',
    validation: (value) => {
        if (!value.trim()) return 'Email is required';
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
            return 'Please enter a valid email address';
        }
        return null;
    }
});
```

## Migration from Browser Dialogs

### Before (Browser Dialogs)
```javascript
// Old alert usage
alert('File uploaded successfully');

// Old confirm usage
if (confirm('Are you sure you want to delete this item?')) {
    deleteItem();
}

// Old prompt usage
const url = prompt('Enter URL:');
if (url) {
    insertLink(url);
}
```

### After (Custom Notifications)
```javascript
// New toast notification
if (typeof window !== 'undefined' && window.notify) {
    window.notify.success('Upload Complete', 'File uploaded successfully');
}

// New confirmation dialog
if (typeof window !== 'undefined' && window.confirmDialog) {
    const confirmed = await window.confirmDialog({
        title: 'Delete Item',
        message: 'Are you sure you want to delete this item?',
        type: 'danger',
        confirmText: 'Delete',
        cancelText: 'Cancel'
    });
    if (confirmed) {
        deleteItem();
    }
}

// New input dialog
if (typeof window !== 'undefined' && window.promptDialog) {
    const url = await window.promptDialog({
        title: 'Insert Link',
        message: 'Enter the URL you want to link to:',
        placeholder: 'https://example.com'
    });
    if (url) {
        insertLink(url);
    }
}
```

## Design Features

### Responsive Design
- **Desktop**: Notifications appear in top-right corner
- **Mobile**: Optimized positioning and sizing for small screens
- **Tablet**: Adaptive layout that works across all screen sizes

### Accessibility
- **Keyboard Navigation**: Full keyboard support for all dialogs
- **Screen Reader**: Proper ARIA labels and roles
- **Focus Management**: Automatic focus handling
- **Color Contrast**: High contrast for better visibility

### Dark Mode Support
- All components automatically adapt to light/dark theme
- Consistent color schemes across all notification types
- Proper contrast ratios maintained in both modes

### Animation & Transitions
- Smooth slide-in animations for toast notifications
- Fade transitions for modal dialogs
- Staggered animations for multiple notifications
- Performance-optimized CSS transitions

## Customization

### Notification Types
The system supports four notification types with distinct visual styles:

1. **Success**: Green color scheme for positive feedback
2. **Error**: Red color scheme for errors and failures
3. **Warning**: Yellow color scheme for warnings and cautions
4. **Info**: Blue color scheme for informational messages

### Duration Settings
- **Default**: 5 seconds auto-dismiss
- **Customizable**: Per-notification duration settings
- **Persistent**: Notifications that require manual dismissal

### Positioning
- **Fixed Position**: Top-right corner (default)
- **Responsive**: Adapts to screen size
- **Stacking**: Multiple notifications stack vertically

## Error Handling

### Fallback Behavior
The system includes fallback mechanisms:

```javascript
// If notification system is not available, fall back to console
if (typeof window !== 'undefined' && window.notify) {
    window.notify.error('Error', 'Something went wrong');
} else {
    console.error('Something went wrong');
}

// If confirmation dialog is not available, fall back to browser confirm
if (typeof window !== 'undefined' && window.confirmDialog) {
    const confirmed = await window.confirmDialog(options);
} else {
    const confirmed = confirm(`${options.title}\n\n${options.message}`);
}
```

### Validation
- Input validation with real-time feedback
- Error message display for invalid inputs
- Prevent submission of invalid data

## Performance Considerations

### Optimization Features
- **Lazy Loading**: Components loaded only when needed
- **Memory Management**: Automatic cleanup of dismissed notifications
- **Efficient Rendering**: Minimal DOM updates
- **Debounced Actions**: Prevents rapid-fire notifications

### Bundle Size
- **Tree Shaking**: Only used components are included
- **Code Splitting**: Notification system can be loaded separately
- **Minimal Dependencies**: Uses existing UI components

## Testing

### Manual Testing Checklist
- [ ] Toast notifications display correctly on all screen sizes
- [ ] Confirmation dialogs work with keyboard navigation
- [ ] Input dialogs validate input correctly
- [ ] Dark mode styling works properly
- [ ] Animations are smooth and performant
- [ ] Fallback behavior works when system is unavailable

### Automated Testing
The notification system can be tested using:

```javascript
// Test notification display
test('shows success notification', () => {
    window.notify.success('Test', 'Success message');
    // Assert notification is displayed
});

// Test confirmation dialog
test('confirmation dialog returns correct value', async () => {
    const promise = window.confirmDialog({
        title: 'Test',
        message: 'Test message'
    });
    // Simulate user interaction
    const result = await promise;
    expect(result).toBe(true);
});
```

## Maintenance

### Adding New Notification Types
To add new notification types, update the type definitions and styling:

1. Update the `Notification` interface in `NotificationSystem.vue`
2. Add new color classes in `getColorClasses()` function
3. Add new icon handling in `getIcon()` function
4. Update the global notification functions

### Extending Functionality
The system is designed to be extensible:

- **Custom Actions**: Add action buttons to notifications
- **Rich Content**: Support for HTML content in messages
- **Sound Notifications**: Add audio feedback
- **Push Notifications**: Integrate with browser push API

## Troubleshooting

### Common Issues

1. **Notifications not showing**
   - Check if `NotificationSystem` is included in the layout
   - Verify the component is properly mounted
   - Check browser console for JavaScript errors

2. **Dialogs not working**
   - Ensure `GlobalConfirmationDialog` and `GlobalInputDialog` are included
   - Check if the global functions are properly exposed
   - Verify async/await usage for dialog functions

3. **Styling issues**
   - Check if CSS classes are properly applied
   - Verify dark mode toggle functionality
   - Ensure responsive classes are working

### Debug Mode
Enable debug mode by adding to the browser console:

```javascript
window.notificationDebug = true;
```

This will log additional information about notification system operations.

## Future Enhancements

### Planned Features
- **Notification History**: Keep track of recent notifications
- **Notification Preferences**: User-configurable settings
- **Rich Text Support**: Markdown formatting in notifications
- **Notification Categories**: Group notifications by type
- **Auto-archive**: Automatic cleanup of old notifications

### Integration Opportunities
- **Real-time Updates**: WebSocket integration for live notifications
- **Email Integration**: Send notifications via email
- **Mobile App**: Push notifications for mobile users
- **Analytics**: Track notification engagement metrics

## Conclusion

The unified notification system provides a modern, accessible, and user-friendly alternative to browser dialogs. It maintains consistency across the application while offering enhanced functionality and better user experience. The system is designed to be maintainable, extensible, and performant, ensuring it can grow with the application's needs.

For questions or issues, please refer to the troubleshooting section or contact the development team.
