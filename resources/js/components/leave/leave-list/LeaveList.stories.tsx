import type { Leave } from '@/types';
import type { Meta, StoryObj } from '@storybook/react-vite';
import { LeaveList } from './LeaveList';

const makeLeave = (id: number, type: string, first_name: string, last_name: string): Leave =>
    ({
        id,
        type: { id: 1, name: type },
        requester: { id, data: { first_name, last_name } },
    }) as Leave;

const sampleLeaves: Leave[] = [makeLeave(1, 'Ziek', 'Regu', 'Larjoe'), makeLeave(2, 'Verlof', 'Bart', 'Peters')];

const meta: Meta<typeof LeaveList> = {
    title: 'Leaves/LeaveList',
    component: LeaveList,
    parameters: { layout: 'padded' },
    args: { leaves: sampleLeaves },
};

export default meta;
type Story = StoryObj<typeof LeaveList>;

export const Default: Story = {};

