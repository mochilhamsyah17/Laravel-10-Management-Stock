<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Stock Management</title>

    <!-- Global CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/flowbite.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/mutual_ico.ico') }}" type="image/x-icon" />

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    !DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Stock Management</title>

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

        <!-- Select2 -->
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

        <!-- Favicon -->
        <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon" />

        <style>
            /* Font Poppins */
            @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap');

            * {
                font-family: 'Poppins', sans-serif;
            }

            :root {
                --sidebar-width: 280px;
                --navbar-height: 64px;
            }

            html.loading,
            body.loading {
                overflow: hidden;
                height: 100vh;
            }

            /* Loader Styles */
            .loader-wrapper {
                position: fixed;
                width: 100%;
                height: 100%;
                top: 0;
                left: 0;
                background-color: #fff;
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 99999;
            }

            .loader {
                display: inline-block;
                width: 80px;
                height: 80px;
            }

            .loader-inner {
                width: 50px;
                aspect-ratio: 1;
                display: grid;
            }

            .loader-inner::before,
            .loader-inner::after {
                content: "";
                grid-area: 1/1;
                --c: no-repeat radial-gradient(farthest-side, #0000ff 92%, #0000);
                background: var(--c) 50% 0, var(--c) 50% 100%, var(--c) 100% 50%, var(--c) 0 50%;
                background-size: 12px 12px;
                animation: l12 1s infinite;
            }

            .loader-inner::before {
                margin: 4px;
                filter: hue-rotate(45deg);
                background-size: 8px 8px;
                animation-timing-function: linear;
            }

            @keyframes l12 {
                100% {
                    transform: rotate(.5turn);
                }
            }

            /* Navbar Styles */
            .navbar-custom {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                height: var(--navbar-height);
                background: #fff;
                border-bottom: 1px solid #e5e7eb;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
                z-index: 1030;
            }

            .logo-box {
                width: 40px;
                height: 40px;
                background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
                border-radius: 0.5rem;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .avatar-box {
                width: 32px;
                height: 32px;
                background: linear-gradient(135deg, #a855f7 0%, #ec4899 100%);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .notification-btn {
                position: relative;
                width: 40px;
                height: 40px;
                border-radius: 0.5rem;
                border: none;
                background: transparent;
                color: #6b7280;
                transition: all 0.2s;
            }

            .notification-btn:hover {
                background: #f3f4f6;
                color: #111827;
            }

            .notification-badge {
                width: 8px;
                height: 8px;
                background: #ef4444;
                border-radius: 50%;
                position: absolute;
                top: 4px;
                right: 4px;
            }

            /* Sidebar Styles */
            .sidebar {
                position: fixed;
                top: var(--navbar-height);
                left: 0;
                width: var(--sidebar-width);
                height: calc(100vh - var(--navbar-height));
                background: #fff;
                border-right: 1px solid #e5e7eb;
                box-shadow: 1px 0 3px rgba(0, 0, 0, 0.05);
                transition: all 0.3s ease;
                z-index: 1020;
                overflow-y: auto;
            }

            .sidebar::-webkit-scrollbar {
                width: 6px;
            }

            .sidebar::-webkit-scrollbar-track {
                background: transparent;
            }

            .sidebar::-webkit-scrollbar-thumb {
                background: #e5e7eb;
                border-radius: 3px;
            }

            .sidebar::-webkit-scrollbar-thumb:hover {
                background: #d1d5db;
            }

            .sidebar-link {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                padding: 0.75rem 1rem;
                color: #374151;
                text-decoration: none;
                border-radius: 0.5rem;
                transition: all 0.2s;
                font-weight: 500;
            }

            .sidebar-link:hover {
                background: #f9fafb;
                color: #2563eb;
            }

            .sidebar-link.active {
                background: #2563eb;
                color: #fff;
            }

            .sidebar-link svg {
                width: 20px;
                height: 20px;
                flex-shrink: 0;
            }

            .badge-order {
                margin-left: auto;
                background: #dbeafe;
                color: #2563eb;
                font-size: 0.75rem;
                font-weight: 600;
                padding: 0.25rem 0.5rem;
                border-radius: 9999px;
            }

            /* Main Content */
            .main-content {
                margin-left: var(--sidebar-width);
                padding-top: var(--navbar-height);
                min-height: calc(105vh - var(--navbar-height));
                background: #f9fafb;
                transition: all 0.3s ease;
            }

            /* Responsive */
            @media (max-width: 1024px) {
                .sidebar {
                    margin-left: calc(-1 * var(--sidebar-width));
                }

                .sidebar.active {
                    margin-left: 0;
                    box-shadow: 4px 0 6px -1px rgba(0, 0, 0, 0.1);
                }

                .main-content {
                    margin-left: 0 !important;
                }
            }

            .logout-btn {
                width: 100%;
                display: flex;
                align-items: center;
                gap: 0.75rem;
                padding: 0.75rem 1rem;
                color: #374151;
                background: transparent;
                border: none;
                border-radius: 0.5rem;
                transition: all 0.2s;
                font-weight: 500;
            }

            .logout-btn:hover {
                background: #fef2f2;
                color: #dc2626;
            }

            .logout-btn svg {
                width: 20px;
                height: 20px;
            }
        </style>
        @yield('styles')
    </head>

<body>
    <div class="loader-wrapper">
        <span class="loader"></span>
    </div>