import { NotificationList } from '../notification';

export function TestPage() {
    return (
        <NotificationList
            entries={[
                { id: 1, message: 'message 1' },
                { id: 2, message: 'message 2' },
            ]}
        />
    );
}
