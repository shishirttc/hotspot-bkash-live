import express from 'express';
import { createServer as createViteServer } from 'vite';
import axios from 'axios';
import cors from 'cors';
import dotenv from 'dotenv';

dotenv.config();

const app = express();
const PORT = 3000;

app.use(cors());
app.use(express.json());

// bKash Credentials (Hardcoded for debugging to rule out .env parsing issues)
const username = '01770618567';
const password = 'D7DaC<*E*eG';
const appKey = '0vWQuCRGiUX7EPVjQDr0EUAYtc';
const appSecret = 'jcUNPBgbcqEDedNKdvE4G1cAK7D3hCjmJccNPZZBq96QIxxwAMEx';
const baseUrl = 'https://tokenized.sandbox.bka.sh/v1.2.0-beta/tokenized/checkout';

// Helper to get token
async function getBkashToken() {
  try {
    console.log('Requesting bKash Token...');
    console.log('URL:', `${baseUrl}/token/grant`);
    console.log('Headers:', {
      username: username,
      password: '***', // Masked
      app_key: appKey,
      app_secret: '***' // Masked
    });

    const response = await axios.post(
      `${baseUrl}/token/grant`,
      {
        app_key: appKey,
        app_secret: appSecret,
      },
      {
        headers: {
          'Content-Type': 'application/json',
          username: username,
          password: password,
        },
      }
    );

    console.log('Token Response Status:', response.status);
    return response.data.id_token;
  } catch (error) {
    console.error('Error getting bKash token details:', error.response?.data || error.message);
    console.error('Full Error:', error);
    throw new Error('Failed to get bKash token');
  }
}

// Create Payment
app.post('/api/bkash/create', async (req, res) => {
  try {
    const { amount } = req.body;
    console.log('Creating payment for amount:', amount);
    
    const token = await getBkashToken();
    console.log('Token received, creating payment...');

    const appUrl = process.env.APP_URL || `http://localhost:${PORT}`;

    const response = await axios.post(
      `${baseUrl}/create`,
      {
        mode: '0011',
        payerReference: '01770618567',
        callbackURL: `${appUrl}/api/bkash/callback`,
        amount: amount,
        currency: 'BDT',
        intent: 'sale',
        merchantInvoiceNumber: 'Inv' + Math.floor(Math.random() * 100000000),
      },
      {
        headers: {
          'Content-Type': 'application/json',
          Authorization: token,
          'X-APP-Key': appKey,
        },
      }
    );

    console.log('Payment Create Response:', response.data);
    res.json(response.data);
  } catch (error) {
    console.error('Error creating payment:', error.response?.data || error.message);
    res.status(500).json({ error: 'Failed to create payment' });
  }
});

// Callback URL
app.get('/api/bkash/callback', async (req, res) => {
  const { paymentID, status } = req.query;
  const appUrl = process.env.APP_URL || `http://localhost:${PORT}`;

  console.log('Callback received:', { paymentID, status });

  if (status === 'success' || status === 'Completed') {
    try {
      const token = await getBkashToken();
      
      const response = await axios.post(
        `${baseUrl}/execute`,
        {
          paymentID: paymentID,
        },
        {
          headers: {
            'Content-Type': 'application/json',
            Authorization: token,
            'X-APP-Key': appKey,
          },
        }
      );

      console.log('Execute Response:', response.data);

      if (response.data && response.data.statusCode === '0000') {
        // Payment Success
        res.redirect(`${appUrl}/?trxID=${response.data.trxID}&paymentID=${paymentID}`);
      } else {
        // Payment Failed at Execute
        console.error('Execute failed:', response.data);
        res.redirect(`${appUrl}/?message=${encodeURIComponent(response.data.statusMessage)}`);
      }
    } catch (error) {
      console.error('Error executing payment:', error.response?.data || error.message);
      res.redirect(`${appUrl}/?message=ExecutionFailed`);
    }
  } else {
    // Payment Cancelled or Failed
    res.redirect(`${appUrl}/?message=${status}`);
  }
});

// Vite Middleware
async function startServer() {
  if (process.env.NODE_ENV !== 'production') {
    const vite = await createViteServer({
      server: { middlewareMode: true },
      appType: 'spa',
    });
    app.use(vite.middlewares);
  } else {
    // In production, serve static files from dist
    app.use(express.static('dist'));
  }

  app.listen(PORT, '0.0.0.0', () => {
    console.log(`Server running on http://localhost:${PORT}`);
  });
}

startServer();
