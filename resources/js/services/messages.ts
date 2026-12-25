import type { Message } from '@/types/message';
import { http } from './http';

export type ContactFields = {
    name: string;
    email: string;
    message: string;
};

export async function sendMessage(fields: ContactFields) {
    const response = await http.post<{ message: string }>('/contact', fields);

    return response.data.message;
}

export async function markMessageRead(id: number) {
    const response = await http.patch<Message>(`/messages/${id}/read`);

    return response.data;
}
