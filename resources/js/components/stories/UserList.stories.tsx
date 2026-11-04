import { UserList } from '../user-list/UserList';
import { UserListEntry } from '../user-list/UserListEntry';

const users = [
    { id: 1, first_name: 'Jan', last_name: 'Jansen', action: '#' },
    { id: 2, first_name: 'Regu', last_name: 'Larjoe', action: '#' },
    { id: 3, first_name: 'Piet', last_name: 'de Vries', action: '#' },
];

export default {
    title: 'UserList/UserList',
    component: UserList,
};

export const Lijst = {
    args: { users },
};

export const Kaart = {
    render: () => <UserListEntry {...users[0]} />,
};
