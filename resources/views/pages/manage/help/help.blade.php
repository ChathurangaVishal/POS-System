@extends('layouts.dashboard-layout')

@section('title', 'Help')

@section('style')
 <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f9fafb;
      color: #333;
    }

    header {
      background-color: #fff;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      position: sticky;
      top: 0;
      z-index: 50;
    }

    .container {
      max-width: 1200px;
      margin: auto;
      padding: 0 16px;
    }

    .header-inner {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 16px 0;
    }

    nav a {
      color: #2563eb;
      text-decoration: none;
    }

    nav a:hover {
      text-decoration: underline;
    }

    main {
      padding: 40px 16px;
    }

    .text-center {
      text-align: center;
    }

    .section-title {
      font-size: 28px;
      font-weight: 600;
      margin-bottom: 10px;
    }

    .section-description {
      color: #666;
    }

    .grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 24px;
    }

    @media (min-width: 768px) {
      .grid {
        grid-template-columns: repeat(3, 1fr);
      }
    }

    .card {
      background-color: #fff;
      padding: 24px;
      border-radius: 12px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.06);
      transition: box-shadow 0.3s ease;
    }

    .card:hover {
      box-shadow: 0 6px 10px rgba(0,0,0,0.1);
    }

    .card h3 {
      font-size: 20px;
      font-weight: 600;
      margin-bottom: 12px;
    }

    .card ul {
      padding-left: 20px;
      font-size: 14px;
      color: #444;
    }

    .card a {
      display: block;
      margin-top: 16px;
      font-size: 14px;
      color: #2563eb;
      text-decoration: none;
    }

    .card a:hover {
      text-decoration: underline;
    }

    .form-section {
      background-color: #fff;
      padding: 32px;
      margin-top: 60px;
      border-radius: 12px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.06);
    }

    .form-section h3 {
      font-size: 24px;
      font-weight: 600;
      margin-bottom: 20px;
    }

    form {
      display: grid;
      gap: 16px;
    }

    @media (min-width: 768px) {
      form {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    form label {
      font-weight: 500;
      margin-bottom: 4px;
      display: block;
    }

    form input, form textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      box-sizing: border-box;
    }

    form textarea {
      resize: vertical;
    }

    .form-section button {
      grid-column: span 2;
      padding: 12px 24px;
      background-color: #2563eb;
      color: #fff;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .form-section button:hover {
      background-color: #1e40af;
    }

    footer {
      background-color: #fff;
      padding: 24px 0;
      text-align: center;
      font-size: 14px;
      color: #888;
      margin-top: 60px;
    }
  </style>
@endsection

@section('content')
 <main class="container">
    <section class="text-center">
      <h2 class="section-title">Help & Support</h2>
      <p class="section-description">Find answers, get support, and connect with us if you need help with the POS system.</p>
    </section>

    <section class="grid">
      <!-- FAQ Card -->
      <div class="card">
        <h3>Frequently Asked Questions</h3>
        <ul>
          <li>How do I add a new product?</li>
          <li>How can I view sales reports?</li>
          <li>How to reset my password?</li>
        </ul>
        <a href="#">View all FAQs</a>
      </div>

      <!-- Contact Support Card -->
      <div class="card">
        <h3>Contact Support</h3>
        <p>Having trouble? Reach out to us anytime.</p>
        <ul>
          <li>Email: <a href="mailto:support@possystem.com">support@possystem.com</a></li>
          <li>Phone: +123-456-7890</li>
        </ul>
      </div>

      <!-- Report an Issue Card -->
      <div class="card">
        <h3>Report a Problem</h3>
        <p>Found a bug or an issue? Let us know.</p>
        <a href="#">Submit a report</a>
      </div>
    </section>

    <!-- Feedback Form -->
    <section class="form-section">
      <h3>Send us your Feedback</h3>
      <form>
        <div>
          <label>Your Name</label>
          <input type="text" placeholder="John Doe" />
        </div>
        <div>
          <label>Your Email</label>
          <input type="email" placeholder="email@example.com" />
        </div>
        <div style="grid-column: span 2;">
          <label>Message</label>
          <textarea placeholder="Write your message here..." rows="6"></textarea>
        </div>
        <button type="submit">Submit</button>
      </form>
    </section>
  </main>

  <footer>
    &copy; 2025 POS System. All rights reserved.
  </footer>
@endsection

@section('script')

@endsection
