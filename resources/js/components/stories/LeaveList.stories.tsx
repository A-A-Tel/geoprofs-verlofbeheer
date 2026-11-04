import type { Leave } from '@/types';
import { LeaveList } from '../leave/leave-list/LeaveList';
import { LeaveListEntry } from '../leave/leave-list/LeaveListEntry';

// Ziggy's route() bestaat niet in Storybook, dus een simpele vervanger
(globalThis as any).route = () => '#';

const leaves: Leave[] = [
    {
        id: 1,
        type: { id: 1, name: 'Vakantie' },
        requester: { userId: 1, first_name: 'Jan', last_name: 'Jansen', phone_number: '0612345678' },
        reason: 'Zomervakantie',
    },
    {
        id: 2,
        type: { id: 2, name: 'Ziekte' },
        requester: { userId: 2, first_name: 'Regu', last_name: 'Larjoe', phone_number: '0687654321' },
        reason: 'Griep',
    },
];

export default {
    title: 'LeaveList/LeaveList',
    component: LeaveList,
};

export const Lijst = {
    args: { leaves },
};

export const Kaart = {
    render: () => <LeaveListEntry leave={leaves[0]} action="#" />,
};
