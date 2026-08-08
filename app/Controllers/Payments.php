<?php

namespace App\Controllers;

use App\Models\PaymentModel;
use App\Models\LetterModel;

class Payments extends BaseController
{
    public function checkout($letter_id)
    {
        $letterModel = new LetterModel();
        $data['letter'] = $letterModel->find($letter_id);
        return view('payments/checkout', $data);
    }

    public function process()
    {
        $model = new PaymentModel();
        $letter_id = $this->request->getPost('letter_id');

        $model->save([
            'letter_id'      => $letter_id,
            'amount'         => $this->request->getPost('amount'),
            'transaction_id' => 'TXN' . strtoupper(uniqid()),
            'status'         => 'completed'
        ]);

        // Update letter status to reflect payment
        $letterModel = new LetterModel();
        $letterModel->update($letter_id, ['payment_status' => 'paid']);

        return redirect()->to('/letters/view/' . $letter_id)->with('success', 'Payment processed successfully.');
    }
}