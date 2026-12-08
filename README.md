# CargoTrace — Global Shipment Visibility & Tracking Platform

**Live Application:** https://cargotrace-alfi.wasmer.app  
**Author:** Alfi Munira (250180146) — Information Systems, Universitas Malikussaleh

## Overview & Problem Statement
In global supply chains, shipment updates are often fragmented across carriers and operational teams, leaving customers without real-time visibility and delaying responses to customs holds or port congestion. **CargoTrace** solves this by providing an end-to-end shipment visibility platform with enforced lifecycle transitions, append-only tracking timelines, deterministic ETA/delay calculation, exception management, interactive route mapping, and an authenticated REST API.

## Key Features
- **Role-Based Access Control (RBAC):** Server-side authorization via middleware and policies for `Admin`, `Operator`, and `Customer`.
- **Enforced Shipment Lifecycle:** Strict state machine (`CREATED` → `BOOKED` → `PICKED_UP` → `IN_TRANSIT` → `DELIVERED`) validated inside database transactions.
- **Append-Only Tracking & Interactive Map:** Historical tracking events visualized on a **Leaflet.js + OpenStreetMap** route map with real-time weather context from **Open-Meteo API**.
- **Deterministic ETA & Delay Rules:** Automated delay calculation (`LOW`, `MEDIUM`, `HIGH`) with configurable global and per-carrier thresholds.
- **Exception Management & Notifications:** Tracks 6 exception types (`CUSTOMS_HOLD`, `WEATHER_DELAY`, `PORT_CONGESTION`, `DAMAGED`, `MISROUTED`, `DOCUMENTATION_ISSUE`), automated audit logging via Eloquent Observers, and in-app customer notifications.
- **Authenticated REST API:** Token-based API via **Laravel Sanctum** with consistent JSON error responses and a 26-request Postman collection.

## Tech Stack
- **Backend:** PHP 8.3, Laravel 13, Eloquent ORM, Laravel Breeze, Laravel Sanctum
- **Frontend:** Blade Templates, Tailwind CSS, Alpine.js, Leaflet.js 1.9.4, Chart.js 4.4
- **Database:** MySQL 8+
- **External APIs:** Open-Meteo Weather API (via Laravel HTTP Client with timeout & caching), OpenStreetMap Tiles
- **Testing & Deployment:** PHPUnit (99 automated tests), Postman, GitHub, Wasmer.io

## Local Setup & Installation
1. Clone the repository:
   ```bash
   git clone [https://github.com/alfi250180146-bit/cargotrace.git](https://github.com/alfi250180146-bit/cargotrace.git)
   cd cargotrace