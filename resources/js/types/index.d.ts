export interface SidebarItem {
    name: string;
    route: string;
    icon: any;
    params?: Record<string, string | number>;
    children?: string[];
    show: boolean;
}
export interface IUser {
    id: string;
    name: string;
    username: string;
    type: string;
    status: string;
    created_at: Date;
    roles?: IRole[];
}

interface IRole {
    id: string;
    name: string;
}

export interface IClient {
    id: string;
    name: string;
    phone: string;
    address: string;
    identification_number: string;
    reference: string;
    status: string;
}

interface IPayment {
    id: number | string;
    date: string;
    amount: number | string;
    loan?: {
        client?: {
            name: string;
        };
    };
}
