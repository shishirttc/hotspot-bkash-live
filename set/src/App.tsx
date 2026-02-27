import { useState, useEffect } from 'react';
import { motion } from 'motion/react';
import { Loader2, CheckCircle, XCircle, CreditCard } from 'lucide-react';

export default function App() {
  const [loading, setLoading] = useState(false);
  const [status, setStatus] = useState<'idle' | 'success' | 'fail'>('idle');
  const [message, setMessage] = useState('');
  const [trxID, setTrxID] = useState('');
  const [paymentUrl, setPaymentUrl] = useState('');

  useEffect(() => {
    const params = new URLSearchParams(window.location.search);
    const statusParam = params.get('status');
    const msgParam = params.get('message');
    const trxParam = params.get('trxID');
    const paymentID = params.get('paymentID');

    if (trxParam) {
      setStatus('success');
      setTrxID(trxParam);
      // Clean URL
      window.history.replaceState({}, '', '/');
    } else if (msgParam) {
      setStatus('fail');
      setMessage(decodeURIComponent(msgParam));
      // Clean URL
      window.history.replaceState({}, '', '/');
    }
  }, []);

  const handlePayment = async () => {
    setLoading(true);
    setMessage('');
    try {
      const response = await fetch('/api/bkash/create', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({ amount: '100' }), // Example amount
      });

      if (!response.ok) {
        throw new Error('Network response was not ok');
      }

      const data = await response.json();

      if (data.bkashURL) {
        // In iframe environments (like AI Studio), we must open in a new tab
        // because bKash blocks embedding via X-Frame-Options.
        // We can't auto-open due to popup blockers on async calls, 
        // so we'll ask the user to click.
        setPaymentUrl(data.bkashURL);
      } else {
        console.error('Failed to get bKash URL', data);
        setStatus('fail');
        setMessage('Failed to initiate payment. Please check console for details.');
      }
    } catch (error) {
      console.error('Error:', error);
      setStatus('fail');
      setMessage('An error occurred while connecting to the server.');
    } finally {
      setLoading(false);
    }
  };

  const openPaymentWindow = () => {
    if (paymentUrl) {
      window.open(paymentUrl, '_blank');
    }
  };

  return (
    <div className="min-h-screen bg-gray-50 flex items-center justify-center p-4 font-sans text-gray-900">
      <motion.div 
        initial={{ opacity: 0, y: 20 }}
        animate={{ opacity: 1, y: 0 }}
        className="bg-white rounded-2xl shadow-xl p-8 max-w-md w-full border border-gray-100"
      >
        <div className="text-center mb-8">
          <div className="mx-auto bg-pink-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
             <CreditCard className="text-pink-600" size={32} />
          </div>
          <h1 className="text-2xl font-bold text-gray-900 mb-2">bKash Payment Demo</h1>
          <p className="text-gray-500">Secure payment integration example</p>
        </div>

        {status === 'idle' && !paymentUrl && (
          <div className="space-y-6">
            <div className="bg-gray-50 rounded-xl p-6 border border-gray-200">
              <div className="flex justify-between items-center mb-4">
                <span className="text-gray-600">Product</span>
                <span className="font-medium text-gray-900">Premium Subscription</span>
              </div>
              <div className="flex justify-between items-center text-lg font-bold text-pink-600">
                <span>Total</span>
                <span>BDT 100.00</span>
              </div>
            </div>

            <button
              onClick={handlePayment}
              disabled={loading}
              className="w-full bg-[#e2136e] hover:bg-[#c20e5d] text-white font-bold py-4 px-6 rounded-xl transition-all transform active:scale-[0.98] flex items-center justify-center gap-2 shadow-lg shadow-pink-200 disabled:opacity-70 disabled:cursor-not-allowed"
            >
              {loading ? (
                <>
                  <Loader2 className="animate-spin" size={20} />
                  Processing...
                </>
              ) : (
                <>
                  Pay with bKash
                </>
              )}
            </button>
            <p className="text-xs text-center text-gray-400 mt-4">
              Secure payment powered by bKash Sandbox
            </p>
          </div>
        )}

        {status === 'idle' && paymentUrl && (
           <div className="space-y-6 text-center">
             <div className="bg-yellow-50 p-4 rounded-lg border border-yellow-200 text-sm text-yellow-800 mb-4">
               Payment initiated! Click below to proceed to bKash secure gateway.
             </div>
             <button
               onClick={openPaymentWindow}
               className="w-full bg-[#e2136e] hover:bg-[#c20e5d] text-white font-bold py-4 px-6 rounded-xl transition-all transform active:scale-[0.98] shadow-lg shadow-pink-200"
             >
               Proceed to bKash
             </button>
             <button
               onClick={() => setPaymentUrl('')}
               className="text-sm text-gray-500 hover:text-gray-700 underline"
             >
               Cancel
             </button>
           </div>
        )}

        {status === 'success' && (
          <div className="text-center space-y-6">
            <div className="flex justify-center">
              <CheckCircle className="text-green-500 w-20 h-20" />
            </div>
            <div>
              <h2 className="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h2>
              <p className="text-gray-600">Thank you for your purchase.</p>
            </div>
            
            {trxID && (
              <div className="bg-gray-50 p-4 rounded-lg border border-gray-200 text-left">
                <p className="text-xs text-gray-500 uppercase tracking-wider mb-1">Transaction ID</p>
                <p className="font-mono text-gray-900 font-medium break-all">{trxID}</p>
              </div>
            )}
            
            <button
              onClick={() => setStatus('idle')}
              className="w-full mt-6 text-pink-600 font-bold hover:text-pink-700 py-3 px-6 rounded-xl border-2 border-pink-100 hover:border-pink-200 transition-colors"
            >
              Make another payment
            </button>
          </div>
        )}

        {status === 'fail' && (
          <div className="text-center space-y-6">
            <div className="flex justify-center">
              <XCircle className="text-red-500 w-20 h-20" />
            </div>
            <div>
              <h2 className="text-2xl font-bold text-gray-900 mb-2">Payment Failed</h2>
              <p className="text-gray-600">{message || 'Something went wrong.'}</p>
            </div>
            
            <button
              onClick={() => { setStatus('idle'); setMessage(''); }}
              className="w-full bg-gray-900 text-white font-bold py-4 px-6 rounded-xl hover:bg-gray-800 transition-colors shadow-lg"
            >
              Try Again
            </button>
          </div>
        )}
      </motion.div>
    </div>
  );
}
