import axios from 'axios';

// Ask Laravel for JSON, including when it returns an error.
export const http = axios.create({
    headers: {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    },
});

type RequestFailure = {
    message: string;
    fields: Record<string, string[]>;
};

// Convert JSON errors into values the forms can display.
export function requestFailure(error: unknown): RequestFailure {
    if (axios.isAxiosError<{ errors?: Record<string, string[]> }>(error)) {
        switch (error.response?.status) {
            case 422:
                return {
                    message: 'Check the fields and try again.',
                    fields: error.response.data.errors ?? {},
                };
            case 401:
                return {
                    message: 'Your session ended. Sign in and try again.',
                    fields: {},
                };
            case 403:
                return {
                    message: 'Only the portfolio owner can change projects.',
                    fields: {},
                };
            case 419:
                return {
                    message: 'Refresh the page, then submit the form again.',
                    fields: {},
                };
            case 404:
                return {
                    message: 'This project no longer exists. Refresh the list.',
                    fields: {},
                };
            case 429:
                return {
                    message: 'Too many attempts. Wait a moment and try again.',
                    fields: {},
                };
        }
    }

    return {
        message: 'The request failed. Check the connection and try again.',
        fields: {},
    };
}
