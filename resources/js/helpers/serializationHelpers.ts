import { Action, LeaveWindow } from '@/types';

export function serializeAction(action: Action | null): string {
    switch (action) {
        case 'store':
            return 'aangemaakt';
        case 'update':
            return 'bewerkt';
        case 'destroy':
            return 'vernietigd';
        default:
            return 'behandeld';
    }
}

export function serializeLeaveWindow(window: LeaveWindow): string {
    switch (window) {
        case LeaveWindow.CurrentDay:
            return 'Op dezelfde dag';
        case LeaveWindow.SingleDay:
            return 'Op een enkele dag';
        case LeaveWindow.MultiDay:
            return 'Over meerdere dagen';
    }
}
