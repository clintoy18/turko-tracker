import React from "react";
import { Head } from "@inertiajs/react";

export default function Dashboard() {
    return (
        <>
            <Head title="Lender Dashboard" />
            <div className="min-h-screen bg-gray-100 flex flex-col items-center justify-center">
                <h1 className="text-3xl font-bold text-green-600 mb-6">
                    Lender Dashboard
                </h1>
                <p className="text-gray-700 text-lg">
                    Welcome, Lender! 💰 Here you can track investments, borrowers, and more.
                </p>
            </div>
        </>
    );
}
