import { show } from '@/routes/leaves';
import type { Leave } from '@/types';
import type { Meta, StoryObj } from '@storybook/react-vite';
import { LeaveListEntry } from './LeaveListEntry';

const makeLeave = (id: number, type: string, first_name: string, last_name: string): Leave =>
    ({
        id,
        type: { id: 1, name: type },
        requester: { id, data: { first_name, last_name } },
    }) as Leave;

const meta: Meta<typeof LeaveListEntry> = {
    title: 'Leaves/LeaveListEntry',
    component: LeaveListEntry,
    parameters: { layout: 'centered' },
    args: {
        leave: makeLeave(1, 'Vakantie', 'Regu', 'Larjoe'),
        action: show(1),
    },
};

export default meta;
type Story = StoryObj<typeof LeaveListEntry>;

export const Default: Story = {};

export const Sick: Story = {
    args: { leave: makeLeave(2, 'Ziek', 'Regu', 'Larjoe') },
};
