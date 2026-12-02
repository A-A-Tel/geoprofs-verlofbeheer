import { Action } from '@/types';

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
