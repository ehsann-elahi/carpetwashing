@extends('layouts.app')
@section('title', 'Carpet Cleaning Dubai Services | Carpet Washing')
@section('description',
'Expert carpet cleaning Dubai by Carpet Washing. Deep wash, stain removal & sanitization with free pickup & delivery.')
@section('og:title', 'Carpet Cleaning Dubai Services | Carpet Washing')
@section('og:description',
'Expert carpet cleaning Dubai by Carpet Washing. Deep wash, stain removal & sanitization with free pickup & delivery.')
@section('og:url', 'https://carpetwashing.ae/')
@section('canonical', rtrim(url()->current(), '/') . '/')
@section('styles')
<style>
    .product__item {
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        background-color: #fff;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
        /* ensures equal height */
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .product__item:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.1);
    }

    .product__item__image img {
        border-top-left-radius: 20px;
        border-top-right-radius: 20px;
        width: 100%;
        height: 220px;
        object-fit: cover;
    }

    .product__item__content {
        padding: 25px;
        border-bottom-left-radius: 20px;
        border-bottom-right-radius: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }


    .service-card {
        height: 610px;
        /* Set your desired fixed height */
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        overflow: hidden;
        box-sizing: border-box;
    }


    .service-card__image img {
        height: 150px;
        object-fit: cover;
        width: 100%;
    }

    .service-card__content {
        flex-grow: 1;
        padding: 15px;
        overflow: hidden;
    }

    .logooo .sec-title__tagline::before,
    .logooo .sec-title__tagline::after {
        display: none !important;
    }

    .partners-static-wrapper {
        background-color: #F9F9F9;
        padding: 20px 0;
        text-align: center;
        border-top: 1px solid #E5E5E5;
        border-bottom: 1px solid #E5E5E5;
    }

    .partners-static-track {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
        gap: 30px;
        max-width: 1200px;
        margin: auto;
    }

    .partner-logo {
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        height: 100px;
        width: 90px;
        transition: transform 0.3s ease;
    }

    .partner-logo:hover {
        transform: scale(1.05);
    }

    .partner-logo img {
        max-height: 80px;
        max-width: 100%;
        object-fit: contain;
    }

    /* Curtain Laundry Custom Logo */
    .custom-logo {
        text-decoration: none;
        flex-direction: row;
        gap: 10px;
        text-align: left;
    }

    .custom-logo:hover {
        text-decoration: none;
    }

    .custom-logo:hover {
        text-decoration: none;
    }

    .logo-text {
        line-height: 1.2;
        font-weight: bold;
    }

    .logo-text .green {
        color: #54B963;
        font-size: 20px;
    }

    .logo-text .black {
        color: #000;
        font-size: 20px;
    }

    .logo-icon i.green-icon {
        color: #54B963;
        font-size: 40px;
    }

    .trust-strip {
        background-color: #FBFAF8;
        padding: 25px 0;
        border-bottom: 1px solid #eaeaea;
    }

    /* Desktop */
    .trust-flex {
        display: flex;
        justify-content: center;
        gap: 80px;
    }

    /* Trust item */
    .trust-item {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 15px;
        font-weight: 700;
        color: #c78b5d;
    }

    .trust-item i {
        font-size: 20px;
        color: #c78b5d;
    }

    /* 🔽 Mobile & Tablet */
    @media (max-width: 768px) {
        .trust-flex {
            flex-wrap: wrap;
            gap: 20px;
            padding: 0 15px;
        }

        .trust-item {
            width: 100%;
            justify-content: center;
            font-size: 14px;
            text-align: center;
        }

        .trust-item i {
            font-size: 18px;
        }
    }

    /* 🔽 Small Mobile */
    @media (max-width: 480px) {
        .trust-strip {
            padding: 18px 0;
        }

        .trust-item {
            font-size: 13px;
            gap: 8px;
        }

        .trust-item i {
            font-size: 16px;
        }
    }



    /* Responsive: Tablets and below */
    @media (max-width: 768px) {
        .partner-logo {
            width: 150px;
            height: 90px;
        }

        .logo-text .green,
        .logo-text .black {
            font-size: 18px;
        }

        .logo-icon i.green-icon {
            font-size: 36px;
        }
    }

    /* Responsive: Mobile screens */
    @media (max-width: 480px) {
        .partner-logo {
            width: 120px;
            height: 80px;
            flex-direction: column;
        }

        .custom-logo {
            flex-direction: column;
            text-align: center;
        }

        .logo-icon {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto;
            /* horizontal center */
            text-align: center;
        }

        .logo-icon i.green-icon {
            margin-top: 5px;
            font-size: 32px;
        }


        .logo-text .green,
        .logo-text .black {
            font-size: 16px;
        }

        .logo-icon i.green-icon {
            font-size: 32px;
        }
    }

    img.aed {
        height: 0.8em;
        width: auto;
        vertical-align: 0.7em;
        content: url("data:image/svg+xml; base64,PHN2ZyB2ZXJzaW9uPSIxLjIiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgdmlld0JveD0iMCAwIDEwMDAgODcwIiB3aWR0aD0iMTAwMCIgaGVpZ2h0PSI4NzAiPgoJPHRpdGxlPkxheWVyIGNvcHk8L3RpdGxlPgoJPHN0eWxlPgoJCS5zMCB7IGZpbGw6ICMwMDAwMDAgfSAKCTwvc3R5bGU+Cgk8cGF0aCBpZD0iTGF5ZXIgY29weSIgY2xhc3M9InMwIiBkPSJtODguMyAxYzAuNCAwLjYgMi42IDMuMyA0LjcgNS45IDE1LjMgMTguMiAyNi44IDQ3LjggMzMgODUuMSA0LjEgMjQuNSA0LjMgMzIuMiA0LjMgMTI1LjZ2ODdoLTQxLjhjLTM4LjIgMC00Mi42LTAuMi01MC4xLTEuNy0xMS44LTIuNS0yNC05LjItMzIuMi0xNy44LTYuNS02LjktNi4zLTcuMy01LjkgMTMuNiAwLjUgMTcuMyAwLjcgMTkuMiAzLjIgMjguNiA0IDE0LjkgOS41IDI2IDE3LjggMzUuOSAxMS4zIDEzLjYgMjIuOCAyMS4yIDM5LjIgMjYuMyAzLjUgMSAxMC45IDEuNCAzNy4xIDEuNmwzMi43IDAuNXY0My4zIDQzLjRsLTQ2LjEtMC4zLTQ2LjMtMC4zLTgtMy4yYy05LjUtMy44LTEzLjgtNi42LTIzLjEtMTQuOWwtNi44LTYuMSAwLjQgMTkuMWMwLjUgMTcuNyAwLjYgMTkuNyAzLjEgMjguNyA4LjcgMzEuOCAyOS43IDU0LjUgNTcuNCA2MS45IDYuOSAxLjkgOS42IDIgMzguNSAyLjRsMzAuOSAwLjR2ODkuNmMwIDU0LjEtMC4zIDk0LTAuOCAxMDAuOC0wLjUgNi4yLTIuMSAxNy44LTMuNSAyNS45LTYuNSAzNy4zLTE4LjIgNjUuNC0zNSA4My42bC0zLjQgMy43aDE2OS4xYzEwMS4xIDAgMTc2LjctMC40IDE4Ny44LTAuOSAxOS41LTEgNjMtNS4zIDcyLjgtNy40IDMuMS0wLjYgOC45LTEuNSAxMi43LTIuMSA4LjEtMS4yIDIxLjUtNCA0MC44LTguOSAyNy4yLTYuOCA1Mi0xNS4zIDc2LjMtMjYuMSA3LjYtMy40IDI5LjQtMTQuNSAzNS4yLTE4IDMuMS0xLjggNi44LTQgOC4yLTQuNyAzLjktMi4xIDEwLjQtNi4zIDE5LjktMTMuMSA0LjctMy40IDkuNC02LjcgMTAuNC03LjQgNC4yLTIuOCAxOC43LTE0LjkgMjUuMy0yMSAyNS4xLTIzLjEgNDYuMS00OC44IDYyLjQtNzYuMyAyLjMtNCA1LjMtOSA2LjYtMTEuMSAzLjMtNS42IDE2LjktMzMuNiAxOC4yLTM3LjggMC42LTEuOSAxLjQtMy45IDEuOC00LjMgMi42LTMuNCAxNy42LTUwLjYgMTkuNC02MC45IDAuNi0zLjMgMC45LTMuOCAzLjQtNC4zIDEuNi0wLjMgMjQuOS0wLjMgNTEuOC0wLjEgNTMuOCAwLjQgNTMuOCAwLjQgNjUuNyA1LjkgNi43IDMuMSA4LjcgNC41IDE2LjEgMTEuMiA5LjcgOC43IDguOCAxMC4xIDguMi0xMS43LTAuNC0xMi44LTAuOS0yMC43LTEuOC0yMy45LTMuNC0xMi4zLTQuMi0xNC45LTcuMi0yMS4xLTkuOC0yMS40LTI2LjItMzYuNy00Ny4yLTQ0bC04LjItMy0zMy40LTAuNC0zMy4zLTAuNSAwLjQtMTEuN2MwLjQtMTUuNCAwLjQtNDUuOS0wLjEtNjEuNmwtMC40LTEyLjYgNDQuNi0wLjJjMzguMi0wLjIgNDUuMyAwIDQ5LjUgMS4xIDEyLjYgMy41IDIxLjEgOC4zIDMxLjUgMTcuOGw1LjggNS40di0xNC44YzAtMTcuNi0wLjktMjUuNC00LjUtMzctNy4xLTIzLjUtMjEuMS00MS00MS4xLTUxLjgtMTMtNy0xMy44LTcuMi01OC41LTcuNS0yNi4yLTAuMi0zOS45LTAuNi00MC42LTEuMi0wLjYtMC42LTEuMS0xLjYtMS4xLTIuNCAwLTAuOC0xLjUtNy4xLTMuNS0xMy45LTIzLjQtODIuNy02Ny4xLTE0OC40LTEzMS0xOTcuMS04LjctNi43LTMwLTIwLjgtMzguNi0yNS42LTMuMy0xLjktNi45LTMuOS03LjgtNC41LTQuMi0yLjMtMjguMy0xNC4xLTM0LjMtMTYuNi0zLjYtMS42LTguMy0zLjYtMTAuNC00LjQtMzUuMy0xNS4zLTk0LjUtMjkuOC0xMzkuNy0zNC4zLTcuNC0wLjctMTcuMi0xLjgtMjEuNy0yLjItMjAuNC0yLjMtNDguNy0yLjYtMjA5LjQtMi42LTEzNS44IDAtMTY5LjkgMC4zLTE2OS40IDF6bTMzMC43IDQzLjNjMzMuOCAyIDU0LjYgNC42IDc4LjkgMTAuNSA3NC4yIDE3LjYgMTI2LjQgNTQuOCAxNjQuMyAxMTcgMy41IDUuOCAxOC4zIDM2IDIwLjUgNDIuMSAxMC41IDI4LjMgMTUuNiA0NS4xIDIwLjEgNjcuMyAxLjEgNS40IDIuNiAxMi42IDMuMyAxNiAwLjcgMy4zIDEgNi40IDAuNyA2LjctMC41IDAuNC0xMDAuOSAwLjYtMjIzLjMgMC41bC0yMjIuNS0wLjItMC4zLTEyOC41Yy0wLjEtNzAuNiAwLTEyOS4zIDAuMy0xMzAuNGwwLjQtMS45aDcxLjFjMzkgMCA3OCAwLjQgODYuNSAwLjl6bTI5Ny41IDM1MC4zYzAuNyA0LjMgMC43IDc3LjMgMCA4MC45bC0wLjYgMi43LTIyNy41LTAuMi0yMjcuNC0wLjMtMC4yLTQyLjRjLTAuMi0yMy4zIDAtNDIuNyAwLjItNDMuMSAwLjMtMC41IDk3LjItMC44IDIyNy43LTAuOGgyMjcuMnptLTEwLjIgMTcxLjdjMC41IDEuNS0xLjkgMTMuOC02LjggMzMuOC01LjYgMjIuNS0xMy4yIDQ1LjItMjAuOSA2Mi0zLjggOC42LTEzLjMgMjcuMi0xNS42IDMwLjctMS4xIDEuNi00LjMgNi43LTcuMSAxMS4yLTE4IDI4LjItNDMuNyA1My45LTczIDcyLjktMTAuNyA2LjgtMzIuNyAxOC40LTM4LjYgMjAuMi0xLjIgMC4zLTIuNSAwLjktMyAxLjMtMC43IDAuNi05LjggNC0yMC40IDcuOC0xOS41IDYuOS01Ni42IDE0LjQtODYuNCAxNy41LTE5LjMgMS45LTIyLjQgMi05Ni43IDJoLTc2Ljl2LTEyOS43LTEyOS44bDIyMC45LTAuNGMxMjEuNS0wLjIgMjIxLjYtMC41IDIyMi40LTAuNyAwLjktMC4xIDEuOCAwLjUgMi4xIDEuMnoiLz4KPC9zdmc+");
    }

    img.aed1 {
        height: 0.8em;
        width: auto;
        vertical-align: 0.01em;
        filter: invert(1);
        content: url("data:image/svg+xml; base64,PHN2ZyB2ZXJzaW9uPSIxLjIiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgdmlld0JveD0iMCAwIDEwMDAgODcwIiB3aWR0aD0iMTAwMCIgaGVpZ2h0PSI4NzAiPgoJPHRpdGxlPkxheWVyIGNvcHk8L3RpdGxlPgoJPHN0eWxlPgoJCS5zMCB7IGZpbGw6ICMwMDAwMDAgfSAKCTwvc3R5bGU+Cgk8cGF0aCBpZD0iTGF5ZXIgY29weSIgY2xhc3M9InMwIiBkPSJtODguMyAxYzAuNCAwLjYgMi42IDMuMyA0LjcgNS45IDE1LjMgMTguMiAyNi44IDQ3LjggMzMgODUuMSA0LjEgMjQuNSA0LjMgMzIuMiA0LjMgMTI1LjZ2ODdoLTQxLjhjLTM4LjIgMC00Mi42LTAuMi01MC4xLTEuNy0xMS44LTIuNS0yNC05LjItMzIuMi0xNy44LTYuNS02LjktNi4zLTcuMy01LjkgMTMuNiAwLjUgMTcuMyAwLjcgMTkuMiAzLjIgMjguNiA0IDE0LjkgOS41IDI2IDE3LjggMzUuOSAxMS4zIDEzLjYgMjIuOCAyMS4yIDM5LjIgMjYuMyAzLjUgMSAxMC45IDEuNCAzNy4xIDEuNmwzMi43IDAuNXY0My4zIDQzLjRsLTQ2LjEtMC4zLTQ2LjMtMC4zLTgtMy4yYy05LjUtMy44LTEzLjgtNi42LTIzLjEtMTQuOWwtNi44LTYuMSAwLjQgMTkuMWMwLjUgMTcuNyAwLjYgMTkuNyAzLjEgMjguNyA4LjcgMzEuOCAyOS43IDU0LjUgNTcuNCA2MS45IDYuOSAxLjkgOS42IDIgMzguNSAyLjRsMzAuOSAwLjR2ODkuNmMwIDU0LjEtMC4zIDk0LTAuOCAxMDAuOC0wLjUgNi4yLTIuMSAxNy44LTMuNSAyNS45LTYuNSAzNy4zLTE4LjIgNjUuNC0zNSA4My42bC0zLjQgMy43aDE2OS4xYzEwMS4xIDAgMTc2LjctMC40IDE4Ny44LTAuOSAxOS41LTEgNjMtNS4zIDcyLjgtNy40IDMuMS0wLjYgOC45LTEuNSAxMi43LTIuMSA4LjEtMS4yIDIxLjUtNCA0MC44LTguOSAyNy4yLTYuOCA1Mi0xNS4zIDc2LjMtMjYuMSA3LjYtMy40IDI5LjQtMTQuNSAzNS4yLTE4IDMuMS0xLjggNi44LTQgOC4yLTQuNyAzLjktMi4xIDEwLjQtNi4zIDE5LjktMTMuMSA0LjctMy40IDkuNC02LjcgMTAuNC03LjQgNC4yLTIuOCAxOC43LTE0LjkgMjUuMy0yMSAyNS4xLTIzLjEgNDYuMS00OC44IDYyLjQtNzYuMyAyLjMtNCA1LjMtOSA2LjYtMTEuMSAzLjMtNS42IDE2LjktMzMuNiAxOC4yLTM3LjggMC42LTEuOSAxLjQtMy45IDEuOC00LjMgMi42LTMuNCAxNy42LTUwLjYgMTkuNC02MC45IDAuNi0zLjMgMC45LTMuOCAzLjQtNC4zIDEuNi0wLjMgMjQuOS0wLjMgNTEuOC0wLjEgNTMuOCAwLjQgNTMuOCAwLjQgNjUuNyA1LjkgNi43IDMuMSA4LjcgNC41IDE2LjEgMTEuMiA5LjcgOC43IDguOCAxMC4xIDguMi0xMS43LTAuNC0xMi44LTAuOS0yMC43LTEuOC0yMy45LTMuNC0xMi4zLTQuMi0xNC45LTcuMi0yMS4xLTkuOC0yMS40LTI2LjItMzYuNy00Ny4yLTQ0bC04LjItMy0zMy40LTAuNC0zMy4zLTAuNSAwLjQtMTEuN2MwLjQtMTUuNCAwLjQtNDUuOS0wLjEtNjEuNmwtMC40LTEyLjYgNDQuNi0wLjJjMzguMi0wLjIgNDUuMyAwIDQ5LjUgMS4xIDEyLjYgMy41IDIxLjEgOC4zIDMxLjUgMTcuOGw1LjggNS40di0xNC44YzAtMTcuNi0wLjktMjUuNC00LjUtMzctNy4xLTIzLjUtMjEuMS00MS00MS4xLTUxLjgtMTMtNy0xMy44LTcuMi01OC41LTcuNS0yNi4yLTAuMi0zOS45LTAuNi00MC42LTEuMi0wLjYtMC42LTEuMS0xLjYtMS4xLTIuNCAwLTAuOC0xLjUtNy4xLTMuNS0xMy45LTIzLjQtODIuNy02Ny4xLTE0OC40LTEzMS0xOTcuMS04LjctNi43LTMwLTIwLjgtMzguNi0yNS42LTMuMy0xLjktNi45LTMuOS03LjgtNC41LTQuMi0yLjMtMjguMy0xNC4xLTM0LjMtMTYuNi0zLjYtMS42LTguMy0zLjYtMTAuNC00LjQtMzUuMy0xNS4zLTk0LjUtMjkuOC0xMzkuNy0zNC4zLTcuNC0wLjctMTcuMi0xLjgtMjEuNy0yLjItMjAuNC0yLjMtNDguNy0yLjYtMjA5LjQtMi42LTEzNS44IDAtMTY5LjkgMC4zLTE2OS40IDF6bTMzMC43IDQzLjNjMzMuOCAyIDU0LjYgNC42IDc4LjkgMTAuNSA3NC4yIDE3LjYgMTI2LjQgNTQuOCAxNjQuMyAxMTcgMy41IDUuOCAxOC4zIDM2IDIwLjUgNDIuMSAxMC41IDI4LjMgMTUuNiA0NS4xIDIwLjEgNjcuMyAxLjEgNS40IDIuNiAxMi42IDMuMyAxNiAwLjcgMy4zIDEgNi40IDAuNyA2LjctMC41IDAuNC0xMDAuOSAwLjYtMjIzLjMgMC41bC0yMjIuNS0wLjItMC4zLTEyOC41Yy0wLjEtNzAuNiAwLTEyOS4zIDAuMy0xMzAuNGwwLjQtMS45aDcxLjFjMzkgMCA3OCAwLjQgODYuNSAwLjl6bTI5Ny41IDM1MC4zYzAuNyA0LjMgMC43IDc3LjMgMCA4MC45bC0wLjYgMi43LTIyNy41LTAuMi0yMjcuNC0wLjMtMC4yLTQyLjRjLTAuMi0yMy4zIDAtNDIuNyAwLjItNDMuMSAwLjMtMC41IDk3LjItMC44IDIyNy43LTAuOGgyMjcuMnptLTEwLjIgMTcxLjdjMC41IDEuNS0xLjkgMTMuOC02LjggMzMuOC01LjYgMjIuNS0xMy4yIDQ1LjItMjAuOSA2Mi0zLjggOC42LTEzLjMgMjcuMi0xNS42IDMwLjctMS4xIDEuNi00LjMgNi43LTcuMSAxMS4yLTE4IDI4LjItNDMuNyA1My45LTczIDcyLjktMTAuNyA2LjgtMzIuNyAxOC40LTM4LjYgMjAuMi0xLjIgMC4zLTIuNSAwLjktMyAxLjMtMC43IDAuNi05LjggNC0yMC40IDcuOC0xOS41IDYuOS01Ni42IDE0LjQtODYuNCAxNy41LTE5LjMgMS45LTIyLjQgMi05Ni43IDJoLTc2Ljl2LTEyOS43LTEyOS44bDIyMC45LTAuNGMxMjEuNS0wLjIgMjIxLjYtMC41IDIyMi40LTAuNyAwLjktMC4xIDEuOCAwLjUgMi4xIDEuMnoiLz4KPC9zdmc+");
    }

    #reviewModal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background: rgba(0, 0, 0, 0.6);
        /* blur background */
    }

    /* Centered modal box */
    #reviewModal .modal-content {
        background: #fff;
        width: 400px;
        margin: 10% auto;
        /* centers vertically & horizontally */
        padding: 20px 25px;
        border-radius: 10px;
        text-align: center;
        animation: popup 0.3s ease;
    }

    /* Close button */
    #reviewModal .close {
        float: right;
        font-size: 24px;
        cursor: pointer;
        color: #333;
    }

    /* Inputs styling */
    #reviewModal input,
    #reviewModal select,
    #reviewModal textarea {
        width: 100%;
        margin: 10px 0;
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
    }

    #reviewModal textarea {
        height: 120px;
    }

    @keyframes popup {
        from {
            transform: scale(0.8);
            opacity: 0;
        }

        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    .owl-theme .owl-nav.disabled+.owl-dots {
        display: none !important;
    }


    /* Base styles (for large screens) */
    .main-slider__item h2 {
        font-size: 18px;
    }

    .main-slider__item h1 {
        font-size: 55px;
        color: var(--floens-black2, #2b1e16);
        font-weight: 700;
        line-height: 1.09;
        letter-spacing: var(--floens-letter-space-xl, -1.65px);
        margin: 0 0 0;
    }

    .main-slider__item p {
        font-size: 16px;
    }

    @media (max-width: 768px) {
        .main-slider__item h2 {

            margin-top: 15px;
        }
    }

    /* Responsive styles for mobile devices */
    @media (max-width: 575.98px) {
        .main-slider__item h2 {
            font-size: 14px;
            margin-top: 13px;
        }

        .main-slider__item h1 {
            font-size: 30px;
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        .main-slider__item p {
            font-size: 14px;
        }
    }
</style>
@endsection
@section('content')
@include('layouts.sidebar')

<div class="page-wrapper">

    <div class="trust-strip">
        <div class="container trust-flex">
            <div class="trust-item"><i class="fa-regular fa-clock"></i> Eco-Friendly</div>
            <div class="trust-item"><i class="fa-solid fa-star"></i> 5-Star Rated</div>
            <div class="trust-item"><i class="fa-solid fa-user-shield"></i> Expert Service</div>
            <div class="trust-item"><i class="fa-solid fa-truck"></i> Free PickUp & Delivery</div>

        </div>
    </div>

    <section class="about-one section-space" id="about">
        <div class="container">
            <div class="row gutter-y-60">
                <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="about-one__image-grid">
                        <div class="about-one__image">
                            <img src="{{ asset('/assets/frontened/images/all/carpet-about-01.webp') }}" alt="about"
                                class="about-one__image__one">
                            <img src="{{ asset('/assets/frontened/images/all/carpet-about-02.webp') }}" alt="about"
                                class="about-one__image__two">
                        </div><!-- /.about-one__image -->
                        <div class="about-one__image">
                            <img src="{{ asset('/assets/frontened/images/all/carpet-boy-01.webp') }}" alt="about"
                                class="about-one__image__three">
                        </div><!-- /.about-one__image -->
                        <div class="about-one__circle-text">
                            <div class="about-one__circle-text__bg"
                                style="background-image: url('assets/frontened/images/resources/about-award-bg-01.jpg');">
                            </div>
                            <img src="{{ asset('/assets/frontened/images/resources/about-award-symbol-01.png') }}"
                                alt="award-symbole" class="about-one__circle-text__image">
                            <div class="about-one__curved-circle curved-circle">
                                <!-- curved-circle start-->
                                <div class="about-one__curved-circle__item curved-circle__item"
                                    data-circle-text-options='{
                         "radius": 84,
                         "forceWidth": true,
                         "forceHeight": true}'>
                                    carpet Washing company
                                </div>
                            </div><!-- curved-circle end-->
                        </div><!-- /.about-one__circle-text -->
                    </div><!-- /.about-one__image-grid -->
                </div><!-- /.col-lg-6 -->
                <div class="col-lg-6">
                    <div class="about-one__content">
                        <div class="sec-title sec-title--border">

                            <h2 class="sec-title__tagline">about us</h2><!-- /.sec-title__tagline -->

                            <h2 class="sec-title__title">UAE's First Industrial Carpet Solutions Provider</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->


                        <div class="about-one__content__text wow fadeInUp" data-wow-duration="1500ms"
                            data-wow-delay="00ms">
                            <h3 class="about-one__text-title">We’re providing the best quality Services in Dubai.</h3>
                            <!-- /.about-one__text-title -->
                            <p class="main-slider__text">We’re proud to deliver the best carpet cleaning services in Dubai, combining advanced machines with modern techniques for deep, thorough results. At Carpet Washing, our professional team handles all types of rugs, including Persian, silk, and handwoven carpetswith gentle yet effective methods. Every treatment is designed to restore freshness, softness, and beauty, leaving your carpets spotless and safe for your family.</p>
                            <!-- /.about-one__text -->
                        </div><!-- /.about-one__content__text -->
                        <div class="row about-one__inner-row gutter-y-40">
                            <div class="col-xl-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                                <div class="about-one__service about-one__service--one">
                                    <div class="about-one__service__icon">
                                        <i class="fas fa-broom"></i>
                                    </div><!-- /.about-one__service__icon -->
                                    <div class="about-one__service__content">
                                        <h4 class="about-one__service__title">Deep Carpet Cleaning</h4>
                                        <!-- /.about-one__service__title -->
                                        <p class="about-one__service__text">Dust, germs, and problems with allergies are no more!</p>
                                        <!-- /.about-one__service__text -->
                                    </div><!-- /.about-one__service__content -->
                                </div><!-- /.about-one__service -->
                            </div><!-- /.col-xl-6 -->
                            <div class="col-xl-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                                <div class="about-one__service about-one__service--two">
                                    <div class="about-one__service__icon">
                                        <i class="fas fa-soap"></i>
                                    </div><!-- /.about-one__service__icon -->
                                    <div class="about-one__service__content">
                                        <h4 class="about-one__service__title">Carpet Cleaner
                                            Stain & Spot Removal</h4>
                                        <!-- /.about-one__service__title -->
                                        <p class="about-one__service__text">Tough stains, spills, and marks are removed with ease!</p>
                                        <!-- /.about-one__service__text -->
                                    </div><!-- /.about-one__service__content -->
                                </div><!-- /.about-one__service -->
                            </div><!-- /.col-xl-6 -->
                        </div><!-- /.row -->

                    </div><!-- /.about-one__content -->
                </div><!-- /.col-lg-6 -->
            </div><!-- /.row -->
        </div><!-- /.container -->

    </section><!-- /.about-one section-space -->
    <!-- about End -->
    <section class="main-slider hero-slider">

        <!-- Background Image -->
        <div class="main-slider__bg" style="background-image: url(/assets/frontened/images/all/carpet-washing-dubai.webp);"></div>

        <!-- Social Icons -->
        <!-- <div class="hero-slider__social">
        <a href="https://facebook.com/"><i class="icon-facebook"></i><span class="sr-only">Facebook</span></a>
        <a href="https://twitter.com/"><i class="icon-twitter"></i><span class="sr-only">Twitter</span></a>
        <a href="https://instagram.com/"><i class="icon-instagram"></i><span class="sr-only">Instagram</span></a>
        <a href="https://youtube.com/"><i class="icon-youtube"></i><span class="sr-only">Youtube</span></a>
    </div> -->

        <!-- Scroll Button -->


        <!-- Static Main Image (NO Slick) -->
        <div class="main-slider__carousel">
            <div class="main-slider__item">
                <div class="main-slider__wrapper container-fluid">
                    <div class="">
                        <div class="">
                            <h2 style="font-size: 18px; margin-top: 20px;">Carpet Washing Solutions</h2>
                            <h1 style=" margin: 0;
    font-size: 50px;
    color: var(--floens-black2, #2b1e16);
    font-weight: 700;
    line-height: 1.09;
    letter-spacing: var(--floens-letter-space-xl, -1.65px);
    margin-bottom: 0;">Best Carpet Cleaning in Dubai</h1>
                            <p class="mt-3">
                                Looking for carpet cleaning Dubai that delivers spotless results without the hassle? Our expert team uses advanced steam cleaning, hot water extraction, and eco‑friendly solutions to restore carpets to their original freshness. From stain removal to odor elimination, we make carpet care simple, affordable, and stress‑free for homes and offices across the city.
                            <p>As a trusted carpet cleaning company, we offer tailored packages for every need, from budget‑friendly options to premium treatments for luxury carpets. With pickup and delivery service, guaranteed satisfaction, and long‑lasting protection, we’re the team Dubai residents rely on for carpets that look and feel brand new.</p>

                            </p>
                            <a href="{{ route('price') }}" class="main-slider__btn floens-btn">
                                <span>Prices & Services</span>
                                <i class="icon-right-arrow"></i>
                            </a>
                        </div>
                    </div>
                    <div class="main-slider__right mt-5">
                        <div class="main-slider__image__inner ">
                            <img src="{{ asset('/assets/frontened/images/all/carpet-washing-dubai-01.webp') }}" alt="Main Slide" class="main-slider__image__one d-none d-md-block">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thumbnails Carousel (Slick Active) -->
        <ul class="main-slider__carousel-thumbs floens-slick__carousel"
            data-slick-options='{
            "slidesToShow": 5,
            "autoplay": true,
            "autoplaySpeed": 2500,
            "infinite": true,
            "vertical": true,
            "focusOnSelect": false,
            "dots": false,
            "arrows": false
        }'>

            <li><img src="{{ asset('/assets/frontened/images/all/carpet-washing-dubai-01.webp') }}" alt="thumb 1"></li>
            <li><img src="{{ asset('/assets/frontened/images/all/carpet-slider-01.webp') }}" alt="thumb 2"></li>
            <li><img src="{{ asset('/assets/frontened/images/all/carpet-slider-02.webp') }}" alt="thumb 3"></li>
            <li><img src="{{ asset('/assets/frontened/images/all/carpet-slider-03.webp') }}" alt="thumb 4"></li>
            <li><img src="{{ asset('/assets/frontened/images/all/carpet-slider-04.webp') }}" alt="thumb 5"></li>
            <li><img src="{{ asset('/assets/frontened/images/all/carpet-slider-05.webp') }}" alt="thumb 6"></li>

        </ul>
    </section>
    <section class="contact-one section-space">

        <div class="container">
            <div class="row gutter-y-40">
                <div class="col-lg-6">
                    <div class="contact-one__content">
                        <div class="sec-title sec-title--border">

                            <h6 class="sec-title__tagline">Choose Us</h6><!-- /.sec-title__tagline -->

                            <h3 class="sec-title__title">Why Choose Us</h3>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->


                        <p class="contact-one__text">When it comes to carpet cleaning in Dubai, we stand out for our commitment to quality, affordability, and care. Our team combines advanced cleaning technology with eco‑friendly solutions to deliver spotless carpets every time.</p><!-- /.contact-one__text -->

                        <ul class="list-unstyled service-details__list">
                            <li>
                                <span class="icon-check"></span>
                                Expertise you can trust – Specialists in Persian, luxury, and everyday carpets
                            </li>
                            <li>
                                <span class="icon-check"></span>
                                Affordable packages – Options for every budget, including cheap carpet cleaning in Dubai
                            </li>
                            <li>
                                <span class="icon-check"></span>
                                Professional service – Friendly team, reliable pickup & delivery, guaranteed satisfaction
                            </li>
                            <li>
                                <span class="icon-check"></span>
                                Advanced methods – Hot water extraction, steam cleaning, and safe detergents for deep results
                            </li>
                            <li>
                                <span class="icon-check"></span>
                                Proven results – Hundreds of happy clients every month, known for the best carpet cleaning in Dubai
                            </li>
                        </ul><!-- /.list-unstyled team-details__list -->

                    </div><!-- /.contact-one__content -->
                </div><!-- /.col-xl-6 -->
                <div class="col-lg-6">

                    <form class="contact-one__form contact-form-validated form-one wow fadeInUp"
                        action="{{ route('contact.store') }}" method="POST">
                        @csrf

                        <div class="contact-one__form__top">
                            <h2 class="contact-one__form__title">Get In Touch With Us And Enjoy <br>
                                Top-Notch Support</h2><!-- /.contact-one__form__title -->
                        </div><!-- /.contact-one__form__top -->
                        <div class="form-one__group form-one__group--grid">
                            <div class="form-one__control form-one__control--input form-one__control--full">
                                <input type="text" name="name" placeholder="Your name">
                            </div><!-- /.form-one__control form-one__control--full -->
                            <div class="form-one__control form-one__control--full">
                                <input type="email" name="email" placeholder="your email">
                            </div><!-- /.form-one__control form-one__control--full -->
                            <div class="form-one__control form-one__control--mesgae form-one__control--full">
                                <textarea name="message" placeholder="Write message"></textarea><!-- /# -->
                            </div><!-- /.form-one__control -->
                            <div class="form-one__control form-one__control--full">
                                <button type="submit" class="floens-btn">
                                    <span>send message</span>
                                    <i class="icon-right-arrow"></i>
                                </button>
                            </div><!-- /.form-one__control -->
                        </div><!-- /.form-one__group -->
                    </form>
                </div><!-- /.col-xl-6 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.contact-one section-space -->

    <!-- services start -->
    <section class="services-one">
        <div class="services-one__bg"
            style="background-image: url(/assets/frontened/images/backgrounds/services-bg-01.png);"></div>
        <!-- /.services-one__bg -->
        <div class="container">
            <div class="services-one__top">
                <div class="row gutter-y-50 align-items-center">
                    <div class="col-lg-7 col-md-10">
                        <div class="sec-title @@extraClassName">

                            <h6 class="sec-title__tagline">services</h6><!-- /.sec-title__tagline -->

                            <h2 class="sec-title__title">We Provides Best Carpet Washing Services in Dubai</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->


                    </div><!-- /.col-lg-7 -->
                    <div class="col-lg-5">
                        <div class="services-one__top__button">
                            <a href="{{ route('price') }}" class="floens-btn services-one__top__btn">
                                <span>view all</span>
                                <i class="icon-right-arrow"></i>
                            </a><!-- /.floens-btn services-one__top__btn -->
                        </div><!-- /.services-one__top__button -->
                    </div><!-- /.col-lg-5 -->
                </div><!-- /.row -->
            </div><!-- /.services-one__top -->
        </div><!-- /.container -->
        <div class="container-fluid services-one__container">
            <div class="services-one__carousel floens-owl__carousel floens-owl__carousel--basic-nav owl-carousel owl-theme"
                data-owl-options='{
			"items": 1,
			"margin": 0,
			"loop": true,
			"smartSpeed": 700,
			"stagePadding": 100,
			"nav": false,
			"navText": ["<span class=\"icon-slide-left-arrow\"></span>","<span class=\"icon-slide-right-arrow\"></span>"],
			"dots": false,
			"autoplay": 600,
			"responsive":{
                "0":{
                    "items": 1,
                    "stagePadding": 0,
                    "margin": 15
                },
                "530":{
                    "items": 1,
                    "stagePadding": 70,
                    "margin": 30
                },
				"576":{
                    "items": 1,
                    "stagePadding": 110,
                    "margin": 30
                },
                "768":{
                    "items": 2,
                    "stagePadding": 50,
                    "margin": 30
                },
                "992":{
                    "items": 2,
                    "stagePadding": 110,
                    "margin": 30
                },
                "1200":{
                    "items": 2,
                    "stagePadding": 200,
                    "margin": 30
                },
                "1400":{
                    "items": 3,
                    "stagePadding": 130,
                    "margin": 30
                },
                "1600":{
                    "items": 3,
                    "stagePadding": 260,
                    "margin": 30
                },
                "1830":{
                    "items": 3,
                    "stagePadding": 375,
                    "margin": 30
                }
			}
		}'>
                <div class="item">
                    <div class="service-card">
                        <div class="service-card__bg"></div><!-- /.service-card__bg -->
                        <div class="service-card__top">
                            <div class="service-card__image">
                                <img src="{{ asset('/assets/frontened/images/all/carpet-washing-service-01.webp') }}"
                                    alt="Tiling & concrete">
                            </div><!-- /.service-card__image -->
                            <div class="service-card__icon">
                                <span class="icon-tile"></span>
                            </div><!-- /.service-card__icon -->
                        </div><!-- /.service-card__top -->
                        <div class="service-card__content">
                            <h3 class="service-card__title"><a href="{{ route('price') }}">Deep Carpet
                                    Washing</a></h3><!-- /.service-card__title -->
                            <p class="service-card__text">Dust, germs, and problems with allergies are no more!
                                Our deep Washing service makes your carpets feeling soft, clean, and new
                                again by entering deeply into the fibers with hot water extraction.
                                And also we do it with strong steam Washing.</p>
                            <!-- /.service-card__text -->
                            <a href="{{ route('price') }}" class="service-card__btn floens-btn floens-btn--border">
                                <span>services</span>
                                <i class="icon-right-arrow"></i>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="service-card">
                        <div class="service-card__bg"></div><!-- /.service-card__bg -->
                        <div class="service-card__top">
                            <div class="service-card__image">
                                <img src="{{ asset('/assets/frontened/images/all/carpet-washing-service-02.webp') }}" alt="Oak Flooring">
                            </div><!-- /.service-card__image -->
                            <div class="service-card__icon">
                                <span class="icon-stones"></span>
                            </div><!-- /.service-card__icon -->
                        </div><!-- /.service-card__top -->
                        <div class="service-card__content">
                            <h3 class="service-card__title"><a href="{{ route('price') }}">Stain & Spot
                                    Removal</a>
                            </h3><!-- /.service-card__title -->
                            <p class="service-card__text">Have a stubborn stain? No issue! Coffee spills, wine stains,
                                pet disasters,
                                ink marks, and more are among the things we specialize in Washing. Our stain remover
                                solutions
                                pass through the carpet deeply without causing any harm.</p>
                            <!-- /.service-card__text -->
                            <a href="{{ route('price') }}" class="service-card__btn floens-btn floens-btn--border">
                                <span>services</span>
                                <i class="icon-right-arrow"></i>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="service-card">
                        <div class="service-card__bg"></div><!-- /.service-card__bg -->
                        <div class="service-card__top">
                            <div class="service-card__image">
                                <img src="{{ asset('/assets/frontened/images/all/carpet-washing-service-03.webp') }}" alt="Vinyl Plank">
                            </div><!-- /.service-card__image -->
                            <div class="service-card__icon">
                                <span class="icon-tiles"></span>
                            </div><!-- /.service-card__icon -->
                        </div><!-- /.service-card__top -->
                        <div class="service-card__content">
                            <h3 class="service-card__title"><a href="{{ route('price') }}">Carpet Sanitization &
                                    Protection</a></h3>
                            <!-- /.service-card__title -->
                            <p class="service-card__text">We remove odors, sanitize carpets, and provide long-term
                                protection to keep them fresh and durable.</p>
                            <!-- /.service-card__text -->
                            <a href="{{ route('price') }}" class="service-card__btn floens-btn floens-btn--border">
                                <span>services</span>
                                <i class="icon-right-arrow"></i>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="service-card">
                        <div class="service-card__bg"></div><!-- /.service-card__bg -->
                        <div class="service-card__top">
                            <div class="service-card__image">
                                <img src="{{ asset('/assets/frontened/images/all/carpet-washing-service-04.webp') }}"
                                    alt="Industrial Flooring">
                            </div><!-- /.service-card__image -->
                            <div class="service-card__icon">
                                <span class="icon-parquet"></span>
                            </div><!-- /.service-card__icon -->
                        </div><!-- /.service-card__top -->
                        <div class="service-card__content">
                            <h3 class="service-card__title"><a href="{{ route('price') }}">Odor
                                    Elimination & Sanitization</a></h3><!-- /.service-card__title -->
                            <p class="service-card__text">Make your surroundings more energizing! We eliminate
                                offensive smells brought on by spills, pets,
                                and daily use. By removing microorganisms, our sanitation procedure guarantees a
                                healthier living and
                                working environment.</p>
                            <!-- /.service-card__text -->
                            <a href="{{ route('price') }}" class="service-card__btn floens-btn floens-btn--border">
                                <span>services</span>
                                <i class="icon-right-arrow"></i>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="service-card">
                        <div class="service-card__bg"></div><!-- /.service-card__bg -->
                        <div class="service-card__top">
                            <div class="service-card__image">
                                <img src="{{asset ('assets/frontened/images/all/carpet-washing-service-05.webp')}}" alt="Carpets & Rugs">
                            </div><!-- /.service-card__image -->
                            <div class="service-card__icon">
                                <span class="icon-carpet"></span>
                            </div><!-- /.service-card__icon -->
                        </div><!-- /.service-card__top -->
                        <div class="service-card__content">
                            <h3 class="service-card__title"><a href="{{ route('price') }}">Carpet Protection &
                                    Maintenance</a>
                            </h3><!-- /.service-card__title -->
                            <p class="service-card__text">Maintain clean carpets for longer! We use protective
                                solutions to help keep your carpets
                                looking great and fresh for many years to come by avoiding damage and stains.</p>
                            <!-- /.service-card__text -->
                            <a href="{{ route('price') }}" class="service-card__btn floens-btn floens-btn--border">
                                <span>services</span>
                                <i class="icon-right-arrow"></i>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
            </div><!-- /.services-one__carousel -->
            <div class="services-one__cursor">
                <i class="icon-arrow-left"></i>
                <span class="services-one__cursor__text">DRAG</span>
                <i class="icon-arrow-right"></i>
            </div><!-- /.services-one__cursor -->
        </div><!-- /.container-fluid -->
    </section><!-- /.services-one section-space-top -->
    <!-- services end -->

    <!-- services info start -->
    <section class="services-one__info">
        <div class="container">
            <div class="services-one__info__inner">
                <div class="services-one__info__bg"
                    style="background-image: url(/assets/frontened/images/all/carpets-industry-bg.webp);"></div>
                <!-- /.services-one__info__bg -->
                <div class="row gutter-y-40 align-items-center">
                    <div class="col-lg-6">
                        <div class="services-one__info__left">
                            <h2 class="services-one__info__title">Get a Professional Carpet Cleaning Dubai Service</h2>
                            <!-- /.services-one__info__title -->
                            <p class="services-one__info__text text-white">When I started my Carpet Washing Company I tried to handle everything myself marketing, legal paper work and even website design. The right professional services transform your business from a constant struggle into a well-oiled machine.</p>
                            <!-- /.services-one__info__text -->
                        </div><!-- /.services-one__info__left -->
                    </div><!-- /.col-lg-6 -->
                    <div class="col-lg-6">
                        <div class="services-one__info__right">
                            <div class="services-one__info__right__inner">
                                <div class="services-one__info__icon">
                                    <span class="fa-brands fa-whatsapp"></span>
                                </div><!-- /.services-one__info__icon -->
                                <a href="https://wa.me/971581964671?text=Hi! Can I ask to schedule a carpet Washing service"
                                    class="services-one__info__number">+971 58 196 4671</a>
                                <!-- /.services-one__info__number -->
                            </div><!-- /.services-one__info__right__inner -->
                        </div><!-- /.services-one__info__right -->
                    </div><!-- /.col-lg-6 -->
                </div><!-- /.row -->
                <div class="services-one__info__shape-one"></div><!-- /.services-one__info__shape-one -->
                <div class="services-one__info__shape-two"></div><!-- /.services-one__info__shape-two -->
            </div><!-- /.services-one__info__inner -->
        </div><!-- /.container -->
    </section><!-- /.services-one__info -->
    <!-- services info end -->

    <section class="pricing-page section-space">
        <h2 class="page-header__title text-black text-center mb-1">Our Pricing</h2>
        <p class="text-black text-center mt-2 mb-5">
            Professional carpet cleaning services in Dubai with transparent pricing, trusted quality, and reliable results.
        </p>

        <div class="container-fluid" style="width: 90% ">
            <div class="row">
                @foreach ($pricing as $price)
                <div class="col-md-6 col-lg-3 py-3">
                    <div class="pricing-card w-100 d-flex flex-column h-100" style="min-height: 100%;">

                        <div class="pricing-card__top">
                            <div class="pricing-card__top__content">
                                <h3 class="pricing-card__title">{{ $price->name }}</h3>
                                <h4 class="pricing-card__price sec-title__title">

                                    {{-- OLD PRICE (if exists) --}}
                                    @if(!is_null($price->old_price))
                                    <span style="text-decoration: line-through; color: #888; font-size: 14px;">
                                        AED {{ number_format($price->old_price, 0) }}
                                    </span>
                                    @endif


                                    {{-- NEW PRICE --}}
                                    <span class="price" style="margin-left: 5px;">
                                        <sup><img class="aed"></sup>
                                        <span class="number">{{ number_format($price->price, 0) }}</span>
                                        <sub>/Sq.meter</sub>
                                    </span>

                                </h4>


                            </div>
                            <div class="pricing-card__top__bg"
                                style="background-image: url(/assets/frontened/images/all/pricing-t-bg-1-2.png);">
                            </div>
                        </div>
                        <div class="pricing-card__content" style="height: 80">
                            <div class="pricing-card__content__bg"
                                style="background-image: url(/assets/frontened/images/all/shape.png);">
                            </div>
                            <div class="pricing-card">
                                <ul class="pricing-card__list">
                                    {!! $price->points !!}
                                </ul>
                            </div>


                            <div class="pricing-card__button">
                                <a href="{{ route('booking') }}" class="floens-btn pricing-card__btn">
                                    <span>Book Now</span>
                                    <i class="icon-right-arrow"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="projects-one">
        <div class="projects-one__bg"
            style="background-image: url(/assets/frontened/images/backgrounds/projects-bg-01.png);">
        </div>
        <!-- /.projects-one__bg -->
        <div class="projects-one__container container-fluid">
            <div class=" mt-5
                projects-one__carousel floens-owl__carousel floens-owl__carousel--basic-nav owl-carousel owl-theme"
                data-owl-options='{
		"items": 1,
		"margin": 0,
		"loop": true,
		"smartSpeed": 700,
		"nav": false,
		"navText": ["<span class=\"icon-slide-left-arrow\"></span>","<span class=\"icon-slide-right-arrow\"></span>"],
		"dots": false,
		"autoplay": 600,
		"rtl": true,
		"responsive":{
			"0":{
				"items": 1,
				"margin": 15
			},
			"530":{
				"items": 1.4,
				"margin": 30
			},
			"576":{
				"items": 1.5,
				"margin": 30
			},
			"768":{
				"items": 1.6,
				"margin": 30
			},
			"992":{
				"items": 1.7,
				"margin": 30
			},
			"1200":{
				"items": 1.7,
				"margin": 30
			},
			"1300":{
				"items": 1.2,
				"margin": 30
			},
			"1400":{
				"items": 1.2,
				"margin": 30
			},
			"1500":{
				"items": 1.29,
				"margin": 30
			},
			"1600":{
				"items": 1.37,
				"margin": 30
			},
			"1700":{
				"items": 1.46,
				"margin": 30
			},
			"1800":{
				"items": 1.64,
				"margin": 30
			}
		}
	}'>
                <div class="item">
                    <div class="project-card @@extraClassName">
                        <a href="{{ route('booking') }}" class="project-card__image">
                            <img src="{{ asset('/assets/frontened/images/all/carpet-washing-projects-01.webp') }}" alt="Modern Tiles">
                        </a><!-- /.project-card__image -->
                        <div class="project-card__content">
                            <h3 class="project-card__tagline">Carpet Washing</h3><!-- /.project-card__tagline -->
                            <div class="project-card__links">
                                <div class="project-card__links__inner">
                                    <h3 class="project-card__title"><a href="{{ route('booking') }}">Booking</a></h3>
                                    <!-- /.project-card__title -->
                                    <a href="{{ route('booking') }}" class="project-card__link floens-btn"><span
                                            class="icon-right-arrow"></span></a><!-- /.project-card__link -->
                                </div><!-- /.project-card__links__inner -->
                            </div><!-- /.project-card__links -->
                        </div><!-- /.project-card__content -->
                    </div><!-- /.project-card -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="project-card @@extraClassName">
                        <a href="{{ route('booking') }}" class="project-card__image">
                            <img src="{{ asset('/assets/frontened/images/all/carpet-washing-projects-02.webp') }}" alt="Modern Tiles">
                        </a><!-- /.project-card__image -->
                        <div class="project-card__content">
                            <h3 class="project-card__tagline">Carpet Washing</h3><!-- /.project-card__tagline -->
                            <div class="project-card__links">
                                <div class="project-card__links__inner">
                                    <h3 class="project-card__title"><a href="{{ route('booking') }}">booking</a></h3>
                                    <!-- /.project-card__title -->
                                    <a href="{{ route('booking') }}" class="project-card__link floens-btn"><span
                                            class="icon-right-arrow"></span></a><!-- /.project-card__link -->
                                </div><!-- /.project-card__links__inner -->
                            </div><!-- /.project-card__links -->
                        </div><!-- /.project-card__content -->
                    </div><!-- /.project-card -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="project-card @@extraClassName">
                        <a href="{{ route('booking') }}" class="project-card__image">
                            <img src="{{ asset('/assets/frontened/images/all/carpet-washing-projects-03.webp') }}" alt="Modern Tiles">
                        </a><!-- /.project-card__image -->
                        <div class="project-card__content">
                            <h3 class="project-card__tagline">Carpet Washing</h3><!-- /.project-card__tagline -->
                            <div class="project-card__links">
                                <div class="project-card__links__inner">
                                    <h3 class="project-card__title"><a href="{{ route('booking') }}">Booking</a></h3>
                                    <!-- /.project-card__title -->
                                    <a href="{{ route('booking') }}" class="project-card__link floens-btn"><span
                                            class="icon-right-arrow"></span></a><!-- /.project-card__link -->
                                </div><!-- /.project-card__links__inner -->
                            </div><!-- /.project-card__links -->
                        </div><!-- /.project-card__content -->
                    </div><!-- /.project-card -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="project-card @@extraClassName">
                        <a href="{{ route('booking') }}" class="project-card__image">
                            <img src="{{ asset('/assets/frontened/images/all/carpet-washing-projects-04.webp') }}" alt="Carpet Washing">
                        </a><!-- /.project-card__image -->
                        <div class="project-card__content">
                            <h3 class="project-card__tagline">Carpet Washing</h3><!-- /.project-card__tagline -->
                            <div class="project-card__links">
                                <div class="project-card__links__inner">
                                    <h3 class="project-card__title"><a href="{{ route('booking') }}">Booking</a></h3>
                                    <!-- /.project-card__title -->
                                    <a href="{{ route('booking') }}" class="project-card__link floens-btn"><span
                                            class="icon-right-arrow"></span></a><!-- /.project-card__link -->
                                </div><!-- /.project-card__links__inner -->
                            </div><!-- /.project-card__links -->
                        </div><!-- /.project-card__content -->
                    </div><!-- /.project-card -->
                </div><!-- /.item -->
            </div><!-- /.projects-one__carousel -->
        </div><!-- /.container-fluid -->
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-7 projects-one__content-col">
                    <div class="projects-one__content">
                        <div class="sec-title sec-title--border">

                            <h6 class="sec-title__tagline">projects</h6><!-- /.sec-title__tagline -->

                            <h2 class="sec-title__title">The Process Behind Our Spotless Result</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->


                        <p class="projects-one__text mb-3">We’ve refined every step of our carpet cleaning through years of experience and customer feedback. By understanding how different carpets react to treatments, we deliver consistent, spotless results every time.</p>
                        <!-- /.projects-one__text -->
                        <div class="projects-one__button">
                            <a href="{{ route('price') }}" class="projects-one__btn floens-btn floens-btn--border">
                                <span>view all</span>
                                <i class="icon-right-arrow"></i>
                            </a><!-- /.projects-one__btn floens-btn -->
                        </div><!-- /.projects-one__button -->
                    </div><!-- /.projects-one__content -->
                </div><!-- /.col-xl-6 col-lg-7 -->
            </div><!-- /.row -->
        </div><!-- /.container -->

    </section><!-- /.projects-one section-space -->
    <section class="reliable-one reliable-one--home section-space-bottom">
        <div class="container">
            <div class="row gutter-y-60">
                <div class="col-lg-6">
                    <div class="reliable-one__content">
                        <div class="sec-title sec-title--border">

                            <h6 class="sec-title__tagline">Achievements</h6><!-- /.sec-title__tagline -->

                            <h2 class="sec-title__title">Our Journey of Excellence</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->


                        <p class="reliable-one__text">From day one, our mission has been clear: provide dependable, high‑quality carpet cleaning without compromise. While we didn’t start with the lowest prices, we built trust by delivering results people noticed. Today, with 9 years of experience, 300+ happy clients every month, and 100% satisfaction, we’re proud to be one of the most trusted names in carpet cleaning Dubai.</p><!-- /.reliable-one__text -->
                        <div class="row align-items-center gutter-y-30">
                            <div class="col-xl-6 col-lg-12 col-md-5 col-sm-6">
                                <div class="reliable-one__info reliable-one__info--one">
                                    <div class="reliable-one__info__icon">
                                        <span class="icon-smiley"></span>
                                    </div><!-- /.reliable-one__info__icon -->
                                    <div class="reliable-one__info__text">
                                        <h4 class="reliable-one__info__title">Happy clients Every Month</h4>
                                        <!-- /.reliable-one__info__title -->
                                        <h5 class="reliable-one__info__total">300+</h5>
                                        <!-- /.reliable-one__info__total -->
                                    </div><!-- /.reliable-one__info__text -->
                                </div><!-- /.reliable-one__info -->
                            </div><!-- /.col-xl-6 col-lg-12 col-md-5 col-sm-6 -->
                            <div class="col-xl-6 col-lg-12 col-md-5 col-sm-6">
                                <div class="reliable-one__info reliable-one__info--two">
                                    <div class="reliable-one__info__icon">
                                        <span class="icon-cooperation"></span>
                                    </div><!-- /.reliable-one__info__icon -->
                                    <div class="reliable-one__info__text">
                                        <h4 class="reliable-one__info__title">Customer Satisfaction</h4>
                                        <!-- /.reliable-one__info__title -->
                                        <h5 class="reliable-one__info__total">100%</h5>
                                        <!-- /.reliable-one__info__total -->
                                    </div><!-- /.reliable-one__info__text -->
                                </div><!-- /.reliable-one__info -->
                            </div><!-- /.col-xl-6 col-lg-12 col-md-5 col-sm-6 -->
                        </div><!-- /.row -->
                        <a href="{{ route('contact') }}" class="floens-btn reliable-one__btn">
                            <span>get in touch</span>
                            <i class="icon-right-arrow"></i>
                        </a><!-- /.floens-btn reliable-one__btn -->
                    </div><!-- /.reliable-one__content -->
                </div><!-- /.col-lg-6 -->
                <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                    <div class="reliable-one__images">
                        <div class="reliable-one__image">
                            <img src="{{ asset('/assets/frontened/images/all/carpet-about-service.webp') }}" alt="reliable"
                                class="reliable-one__image__one">
                            <div class="reliable-one__image__inner">
                                <img src="{{ asset('/assets/frontened/images/all/carpet-washing-achivement-02.webp') }}" alt="reliable"
                                    class="reliable-one__image__two">
                            </div><!-- /.reliable-one__image__inner -->
                            <div class="experience reliable-one__experience">
                                <div class="experience__inner">
                                    <h3 class="experience__year"
                                        style="background-image: url('assets/frontened/images/shapes/reliable-shape-1-01.png');">
                                        9
                                    </h3>
                                    <!-- /.experience__year -->
                                    <p class="experience__text">years of <br> experience</p>
                                    <!-- /.experience__text -->
                                </div><!-- /.experience__inner -->
                            </div><!-- /.experience -->
                        </div><!-- /.reliable-one__image -->
                    </div><!-- /.reliable-one__images -->
                </div><!-- /.col-lg-6 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.reliable-one section-space-bottom -->
    <!-- reliable end -->



    <!-- shop start -->
    <section class="product-home">

        <!-- /.product-home__bg -->
        <div class="container">
            <div class=" logooo sec-title--center">

                <h2 class="sec-title__title " style="color: #fff; font-size: 45px">How it Works</h2>
                <!-- /.sec-title__tagline --> <br>
                <h3 class="sec-title__title mb-5" style="color: #fff; font-size: 28px">Get Back Your Clean Carpet in Four Simple Steps</h3>

            </div><!-- /.sec-title -->


            <div class="row gutter-y-30">
                <div class="col-xl-3 col-lg-4 col-md-6 ">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='000ms'>
                        <div class="product__item__image">
                            <img src="{{ asset('/assets/frontened/images/all/carpet-cleaning-step1.webp') }}" alt="Natural Stone Tiles">
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <div>
                                <h4>Step 1</h4>
                            </div>
                            <h3 class="product__item__title" style="font-size: 18px"><a
                                    href="{{ route('price') }}">Book Your Service</a>
                            </h3>
                            <p> Fast and simple booking anytime.</p>
                            <!-- /.product-title -->

                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.col-md-6 col-lg-4 -->
                <div class="col-xl-3 col-lg-4 col-md-6 ">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='100ms'>
                        <div class="product__item__image">
                            <img src="{{ asset('/assets/frontened/images/all/carpet-washing-projects-03.webp') }}" alt="Mosaic Tiles">
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <div>
                                <h4>Step 2</h4>
                            </div>

                            <h3 class="product__item__title" style="font-size: 18px"><a
                                    href="{{ route('price') }}">Customized Washing
                                    Plan</a>
                            </h3>
                            <p>Made to suit your carpet needs.</p>
                            <!-- /.product-title -->
                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.col-md-6 col-lg-4 -->
                <div class="col-xl-3 col-lg-4 col-md-6 ">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                        <div class="product__item__image">
                            <img src="{{ asset('/assets/frontened/images/all/carpet-washing-projects-02.webp') }}"
                                alt="Terracotta Tiles">
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <div>
                                <h4>Step 3</h4>
                            </div>
                            <h3 class="product__item__title" style="font-size: 18px"><a
                                    href="{{ route('price') }}">Deep Washing
                                    Treatment</a>
                            </h3>
                            <p>Powerful cleaning for perfect results.</p>
                            <!-- /.product-title -->

                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.col-md-6 col-lg-4 -->
                <div class="col-xl-3 col-lg-4 col-md-6 ">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='300ms'>
                        <div class="product__item__image">
                            <img src="{{ asset('/assets/frontened/images/all/carpet-work-process-03.webp') }}" alt="Encaustic Tiless">
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <div>
                                <h4>Step 4</h4>
                            </div>
                            <h3 class="product__item__title" style="font-size: 18px"><a
                                    href="{{ route('price') }}">Quick Dry & Return</a>
                            </h3>
                            <p>Clean carpets delivered fresh and ready.</p>
                            <!-- /.product-title -->

                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.col-md-6 col-lg-4 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.product-home -->
    <!-- shop end -->

    <!-- testimonials start -->
    <section class="testimonials-one section-space">
        <div class="container">
            <div class="row">
                <div class="testimonials-one__image-col col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                    <div class="testimonials-one__image">
                        <img src="{{ asset('/assets/frontened/images/testimonials/testimonials-image-1-1.jpg') }}" alt="testimonials">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="sec-title">
                        <h6 class="sec-title__tagline">Testimonials</h6>
                        <h2 class="sec-title__title">Know us from Our Customers</h2>

                        <!-- Write Review Button -->
                        <div class="text-center mb-4">
                            <button class="floens-btn" id="writeReviewBtn">Write a Review</button>
                        </div>

                        <!-- Review Popup Modal -->
                        <div id="reviewModal" class="modal" style="display:none;">
                            <div class="modal-content">
                                <span class="close">&times;</span>
                                <h3>Submit Your Review</h3>

                                <form id="testimonialForm" action="{{ route('testimonials.store') }}" method="POST">
                                    @csrf
                                    <input type="text" name="name" placeholder="Your Name" required>
                                    <select name="stars" required>
                                        <option value="">Select Stars</option>
                                        <option value="1">⭐</option>
                                        <option value="2">⭐⭐</option>
                                        <option value="3">⭐⭐⭐</option>
                                        <option value="4">⭐⭐⭐⭐</option>
                                        <option value="5">⭐⭐⭐⭐⭐</option>
                                    </select>
                                    <textarea name="comment" placeholder="Write your review" required></textarea>
                                    <button type="submit" class="floens-btn">Submit Review</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Testimonials Carousel -->
                <div class="testimonials-one__testimonials-col col-xl-9">
                    <div class="testimonials-one__carousel floens-owl__carousel floens-owl__carousel--basic-nav owl-carousel owl-theme"
                        data-owl-options='{
                        "items": 1,
                        "margin": 0,
                        "loop": true,
                        "smartSpeed": 700,
                        "nav": false,
                        "dots": true
                    }'>

                        @foreach($testimonials as $t)
                        <div class="item">
                            <div class="testimonials-card testimonials-card--two">

                                <div class="testimonials-card__top">
                                    <div class="floens-ratings">
                                        @for ($i = 0; $i < $t->stars; $i++)
                                            <span class="icon-star"></span>
                                            @endfor
                                    </div>
                                </div>
                                <div class="testimonials-card__content">
                                    <div class="testimonials-card__content__inner">
                                        <p class="testimonials-card__text">"{{ $t->comment }}"</p>
                                    </div>
                                    <div class="testimonials-card__person">
                                        <div class="testimonials-card__person__inner">
                                            <div class="testimonials-card__person__info">
                                                <h3 class="testimonials-card__person__name">{{ $t->name }}</h3>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach


                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- testimonials end -->


    <!-- blog start -->
    <section class="blog-one section-space-two">
        <div class="blog-one__bg" style="background-image: url(/assets/frontened/images/all/carpet-washing-dubai.webp);"></div>
        <!-- /.blog-one__bg -->
        <div class="container">
            <div class="blog-one__top">
                <div class="row gutter-y-50 align-items-center">
                    <div class="col-lg-8">
                        <div class="sec-title @@extraClassName">

                            <h6 class="sec-title__tagline">Blogs</h6><!-- /.sec-title__tagline -->

                            <h2 class="sec-title__title">Don't Miss Our <br> Latest Thoughts</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->


                    </div><!-- /.col-lg-8 -->
                    <div class="col-lg-4">
                        <div class="blog-one__top__button">
                            <a href="{{ route('blogList') }}" target="_blank" class="floens-btn floens-btn--border">
                                <span>view all</span>
                                <i class="icon-right-arrow"></i>
                            </a><!-- /.floens-btn floens-btn--border -->
                        </div><!-- /.blog-one__top__button -->
                    </div><!-- /.col-lg-4 -->
                </div><!-- /.row -->
            </div><!-- /.blog-one__top -->
            <div class="row gutter-y-30">
                @foreach ($blogs as $blog)
                <div class="col-md-6 col-lg-4">
                    <div class="blog-card wow fadeInUp" style="height: 540px;" data-wow-duration='1500ms' data-wow-delay='000ms'>
                        <div class="blog-card__image">
                            <a href="{{ route('blogDetail', ['slug' => Str::slug($blog->title, '-')]) }}"><img
                                    src="{{ asset('assets/upload/prod/' . $blog->image) }}"
                                    alt="{{ $blog->title }}" width="100%"></a>
                            <!-- /.sr-only --></a>
                        </div><!-- /.blog-card__image -->
                        <div class="blog-card__date">
                            <span class="blog-card__date__day">{{ $blog->created_at->format('d') }}</span>
                            <span class="blog-card__date__month">{{ $blog->created_at->format('M') }}</span>
                        </div><!-- /.blog-card__date -->
                        <div class="blog-card__content">
                            <h3 class="blog-card__title"><a href="{{ route('blogDetail', ['slug' => Str::slug($blog->title, '-')]) }}">{{ $blog->title }}</a>
                            </h3>
                            <!-- /.blog-card__title -->
                            {{ Str::words(strip_tags($blog->description), 20, '...') }}
                        </div><!-- /.blog-card__content -->
                        <ul class="list-unstyled blog-card__meta">
                            <li><a><i class="icon-user"></i> by Admin</a></li>
                        </ul><!-- /.list-unstyled blog-card__meta -->
                    </div><!-- /.blog-card -->
                </div><!-- /.col-md-6 col-lg-4 -->
                @endforeach
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.blog-one section-space-two -->
    <!-- blog end -->

    <section class="faq-page section-space">
        <div class="container">
            <h2 class="page-header__title text-black text-center ">Frequently Asked Questions</h2>
            <p class="text-black text-center mb-5">
                We will provide free pick-up and delivery in most of the central parts of Dubai.
            </p>
            <div class="row gutter-y-60">
                <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                    <div class="faq-accordion floens-accordion" data-grp-name="floens-accordion">

                        <!-- FAQ 1 -->
                        <div class="accordion">
                            <div class="accordion-title">
                                <h4>
                                    What service does Carpet Washing provide in Dubai?
                                    <span class="accordion-title__icon"></span>
                                </h4>
                            </div>
                            <div class="accordion-content">
                                <div class="inner">
                                    <p>
                                        Carpet Washing offers professional carpet cleaning services in Dubai, including
                                        deep washing, stain removal, odor treatment, sanitization, and free pickup &
                                        delivery anywhere in the city.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 2 -->
                        <div class="accordion">
                            <div class="accordion-title">
                                <h4>
                                    How do I book carpet cleaning in Dubai with Carpet Washing?
                                    <span class="accordion-title__icon"></span>
                                </h4>
                            </div>
                            <div class="accordion-content">
                                <div class="inner">
                                    <p>
                                        You can book via WhatsApp, phone call, or our website form. Send your location and a
                                        picture of the carpet, and our team will schedule the pickup instantly.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 3 -->
                        <div class="accordion active">
                            <div class="accordion-title">
                                <h4>
                                    Does Carpet Washing offer pickup and delivery in Dubai?
                                    <span class="accordion-title__icon"></span>
                                </h4>
                            </div>
                            <div class="accordion-content">
                                <div class="inner">
                                    <p>
                                        Yes, we provide free pickup and delivery anywhere in Dubai, so you don’t need to
                                        carry heavy carpets yourself. Our team handles everything.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 4 -->
                        <div class="accordion">
                            <div class="accordion-title">
                                <h4>
                                    How long does the carpet cleaning process take?
                                    <span class="accordion-title__icon"></span>
                                </h4>
                            </div>
                            <div class="accordion-content">
                                <div class="inner">
                                    <p>
                                        Most carpets are cleaned, dried, and delivered back within 24–48 hours depending on
                                        the material thickness and weather conditions.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 5 -->
                        <div class="accordion">
                            <div class="accordion-title">
                                <h4>
                                    Can Carpet Washing remove stains and bad smells?
                                    <span class="accordion-title__icon"></span>
                                </h4>
                            </div>
                            <div class="accordion-content">
                                <div class="inner">
                                    <p>
                                        Yes, we specialize in removing coffee stains, food spills, dirt marks, and pet urine
                                        odors using advanced stain-removal and deodorizing treatments.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="faq-accordion floens-accordion" data-grp-name="floens-accordion">

                        <!-- FAQ 6 -->
                        <div class="accordion">
                            <div class="accordion-title">
                                <h4>
                                    Are the cleaning chemicals safe for homes with children and pets?
                                    <span class="accordion-title__icon"></span>
                                </h4>
                            </div>
                            <div class="accordion-content">
                                <div class="inner">
                                    <p>
                                        Yes, we use eco-friendly, non-toxic cleaning solutions that are completely safe for
                                        babies, kids, pets, and sensitive users.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 7 -->
                        <div class="accordion">
                            <div class="accordion-title">
                                <h4>
                                    What types of carpets do you clean?
                                    <span class="accordion-title__icon"></span>
                                </h4>
                            </div>
                            <div class="accordion-content">
                                <div class="inner">
                                    <p>
                                        We clean all types of carpets including Persian rugs, Turkish rugs, shaggy carpets,
                                        wool, silk, office carpets, synthetic carpets, and both handmade and machine-made
                                        rugs.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 8 -->
                        <div class="accordion active">
                            <div class="accordion-title">
                                <h4>
                                    How much does carpet cleaning cost in Dubai?
                                    <span class="accordion-title__icon"></span>
                                </h4>
                            </div>
                            <div class="accordion-content">
                                <div class="inner">
                                    <p>
                                        Prices depend on the size, fabric, and condition of your carpet. For an instant
                                        quote, send us a picture on WhatsApp and our team will provide a quick estimate.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 9 -->
                        <div class="accordion">
                            <div class="accordion-title">
                                <h4>
                                    Why do people in Dubai choose Carpet Washing?
                                    <span class="accordion-title__icon"></span>
                                </h4>
                            </div>
                            <div class="accordion-content">
                                <div class="inner">
                                    <p>
                                        Customers choose us for fast service, affordable pricing, deep washing, odor
                                        removal, eco-friendly cleaning, and free pickup & delivery across Dubai—ensuring
                                        guaranteed fresh results every time.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 10 -->
                        <div class="accordion">
                            <div class="accordion-title">
                                <h4>
                                    Is same-day carpet cleaning available in Dubai?
                                    <span class="accordion-title__icon"></span>
                                </h4>
                            </div>
                            <div class="accordion-content">
                                <div class="inner">
                                    <p>
                                        Yes, same-day pickup is available in selected Dubai areas depending on team
                                        availability and schedule.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- client carousel start -->
    @endsection

    @section('script')

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const modal = document.getElementById("reviewModal");
            const btn = document.getElementById("writeReviewBtn");
            const closeBtn = document.querySelector(".close");

            btn.onclick = () => modal.style.display = "block";

            closeBtn.onclick = () => modal.style.display = "none";

            window.onclick = e => {
                if (e.target === modal) modal.style.display = "none";
            };

        });
    </script>


    @endsection