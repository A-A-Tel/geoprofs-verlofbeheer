import { NotificationList } from '../notification';

export function TestPage() {

    const handleVisibility = (setVisible: (state: boolean) => void) => {
        setVisible(false);
    }

    return (
        <NotificationList
            visibleCallback={handleVisibility}
        />
    );
}
