import React from "react";
import { Head } from "@inertiajs/react";

export default function Dashboard() {
    return (
        <>
            <Head title="Borrower Dashboard" />
            <div className="min-h-screen bg-gray-100 flex flex-col items-center justify-center">
                <h1 className="text-3xl font-bold text-blue-600 mb-6">
                    Borrower Dashboard
                </h1>
                <p className="text-gray-700 text-lg">
                    Welcome, Borrower! 🎉 Here you can view your loans, payments, and more.
                </p>
            </div>
        </>
    );
}
