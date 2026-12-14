import type { LeaveType } from '@/types';
import type { Meta, StoryObj } from '@storybook/react-vite';
import { LeaveCreateModal } from './LeaveCreateModal';

const types = [
    { id: 1, name: 'Verlof' },
    { id: 2, name: 'Ziekte' },
] as LeaveType[];

const meta: Meta<typeof LeaveCreateModal> = {
    title: 'Leaves/LeaveCreateModal',
    component: LeaveCreateModal,
    parameters: { layout: 'padded' },
    argTypes: {
        availableDays: { control: { type: 'number', min: 0 } },
    },
    args: {
        types,
        availableDays: 25,
    },
};

export default meta;
type Story = StoryObj<typeof LeaveCreateModal>;

export const Default: Story = {};
