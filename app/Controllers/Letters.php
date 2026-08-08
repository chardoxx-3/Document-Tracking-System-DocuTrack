<?php

namespace App\Controllers;

use App\Models\LetterModel;
use Google\Client;
use Google\Service\Drive;
use TCPDF;
use App\Models\TagModel;
use App\Models\LetterTagModel;

class Letters extends BaseController
{
    // Google Drive Configuration
GOOGLE_CLIENT_ID=your-new-id
   GOOGLE_CLIENT_SECRET=your-new-secret
   GOOGLE_REFRESH_TOKEN=your-new-token

    /**
     * Helper to setup Google Client using Refresh Token
     */
    private function getDriveService()
    {
        $client = new Client();
        $client->setClientId($this->clientId);
        $client->setClientSecret($this->clientSecret);
        $client->refreshToken($this->refreshToken);
        return new Drive($client);
    }

    public function view($id)
    {
        $model = new LetterModel();
        $data['letter'] = $model->find($id);

        $letterTagModel = new LetterTagModel();
        $data['tags'] = $letterTagModel->getTagsForLetter($id);

        return view('letters/view', $data);
    }

    public function create()
    {
        $data['departments'] = $this->getDepartments();
        $data['services']    = $this->getServices();

        $tagModel    = new \App\Models\TagModel();
        $data['tags'] = $tagModel->orderBy('name', 'ASC')->findAll();

        if ($this->request->getMethod() === 'POST') {
            $model   = new LetterModel();
            $imgData = $this->request->getPost('captured_image');

            if (!$imgData || empty($imgData)) {
                return redirect()->back()->withInput()->with('error', 'No image captured.');
            }

            // 1. SAVE ORIGINAL IMAGE
            $matches = [];
            preg_match('/data:image\/([a-zA-Z]+);base64,/', $imgData, $matches);
            $extension    = $matches[1] ?? 'jpg';
            $base64Data   = str_replace('data:image/' . $extension . ';base64,', '', $imgData);
            $decodedImage = base64_decode($base64Data);

            $imageFileName = 'letter_' . time() . '_' . uniqid() . '.' . $extension;
            $imagePath     = FCPATH . 'uploads/' . $imageFileName;

            if (!is_dir(FCPATH . 'uploads/')) {
                mkdir(FCPATH . 'uploads/', 0777, true);
            }

            file_put_contents($imagePath, $decodedImage);

            // Get form data
            $subject       = $this->request->getPost('subject');
            $submittedDate = $this->request->getPost('date_time');

            if (!empty($submittedDate)) {
                $currentDate = date('Y-m-d H:i:s', strtotime($submittedDate));
            } else {
                $currentDate = date('Y-m-d H:i:s');
            }

            // 2. SAVE DEPARTMENT IF NEW
            $department = $this->request->getPost('department');
            $this->saveDepartmentIfNew($department);

            // 3. CREATE TEMPORARY PDF FOR GOOGLE DRIVE
            $tempPdfName = 'temp_' . time() . '.pdf';
            $tempPdfPath = WRITEPATH . 'temp/' . $tempPdfName;

            if (!is_dir(WRITEPATH . 'temp/')) {
                mkdir(WRITEPATH . 'temp/', 0777, true);
            }

            $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
            $pdf->SetCreator('Archive System');
            $pdf->SetTitle($subject);
            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);
            $pdf->AddPage();
            $pdf->Image($imagePath, 10, 10, 190, 0, '', '', '', false, 300);
            $pdf->Output($tempPdfPath, 'F');

            // 4. UPLOAD TO GOOGLE DRIVE
            $driveFileId = null;
            try {
                $service = $this->getDriveService();

                $year  = date('Y', strtotime($currentDate));
                $month = date('F', strtotime($currentDate));

                $rootFolderId  = $this->findOrCreateFolder($service, "DICT - Document Track");
                $yearFolderId  = $this->findOrCreateFolder($service, $year,  $rootFolderId);
                $monthFolderId = $this->findOrCreateFolder($service, $month, $yearFolderId);

                $formattedDate = date('d/m/Y', strtotime($currentDate));
                $formattedTime = date('h:ia',  strtotime($currentDate));
                $fileName = $this->cleanFileName($subject) . '_' . $formattedDate . '_' . $formattedTime . '.pdf';

                $fileMetadata = new Drive\DriveFile([
                    'name'     => $fileName,
                    'mimeType' => 'application/pdf',
                    'parents'  => [$monthFolderId]
                ]);

                $content   = file_get_contents($tempPdfPath);
                $driveFile = $service->files->create($fileMetadata, [
                    'data'       => $content,
                    'mimeType'   => 'application/pdf',
                    'uploadType' => 'multipart',
                    'fields'     => 'id'
                ]);
                $driveFileId = $driveFile->id;

                if (file_exists($tempPdfPath)) unlink($tempPdfPath);

            } catch (\Exception $e) {
                log_message('error', 'Google Drive Error: ' . $e->getMessage());
                if (file_exists($tempPdfPath)) unlink($tempPdfPath);
                // Continue saving locally even if Drive fails
            }

            $serviceId = $this->request->getPost('service_id');
            $serviceId = ($serviceId !== '' && $serviceId !== null) ? (int)$serviceId : null;

            if ($serviceId !== null) {
                $serviceModel = new \App\Models\ServiceModel();
                if (!$serviceModel->find($serviceId)) {
                    return redirect()->back()->withInput()->with('error', 'Selected service does not exist.');
                }
            }

            // 5. SAVE TO DATABASE
            $saveData = [
                'user_id'         => session()->get('user_id'),
                'subject'         => $subject,
                'sender_receiver' => $this->request->getPost('sender_receiver'),
                'date_time'       => $currentDate,
                'purpose'         => $this->request->getPost('purpose'),
                'letter_type'     => $this->request->getPost('letter_type'),
                'department'      => $department,
                'service_id'      => $serviceId,
                'image_path'      => $imageFileName,
                'drive_id'        => $driveFileId,
                'status'          => $driveFileId ? 'synced' : 'not_synced',
                'online_edit'     => 1
            ];

            if ($model->save($saveData)) {
                $letterId = $model->getInsertID();

                $tagIds = $this->request->getPost('tag_ids');
                if (!empty($tagIds)) {
                    if (is_array($tagIds)) {
                        $tagIds = array_filter($tagIds);
                    } else if (is_string($tagIds)) {
                        $tagIds = array_filter(explode(',', $tagIds));
                    }
                    if (!empty($tagIds)) {
                        $letterTagModel = new \App\Models\LetterTagModel();
                        $letterTagModel->updateLetterTags($letterId, $tagIds);
                    }
                }

                $message = 'Document archived successfully. ';
                $message .= $driveFileId
                    ? 'Synced to Google Drive.'
                    : 'Failed to sync to Google Drive - saved locally.';

                return redirect()->to('/dashboard')->with('success', $message);
            } else {
                if (file_exists($imagePath)) unlink($imagePath);
                return redirect()->back()->withInput()->with('error', 'Failed to save to database.');
            }
        }

        return view('letters/create', $data);
    }

    /**
     * Helper function to clean filename
     */
    private function cleanFileName($filename)
    {
        $clean = preg_replace('/[^\p{L}\p{N}\s\-_]/u', '', $filename);
        $clean = preg_replace('/\s+/', ' ', $clean);
        $clean = trim($clean);
        $clean = str_replace(' ', '_', $clean);
        if (strlen($clean) > 120) {
            $clean = substr($clean, 0, 120);
        }
        return $clean;
    }

    /**
     * Helper function to find or create a folder in Google Drive
     */
    private function findOrCreateFolder($service, $folderName, $parentId = null)
    {
        try {
            $query = "mimeType='application/vnd.google-apps.folder' and name='$folderName' and trashed=false";
            if ($parentId) {
                $query .= " and '$parentId' in parents";
            }

            $results = $service->files->listFiles([
                'q'      => $query,
                'fields' => 'files(id, name)',
                'spaces' => 'drive'
            ]);

            if (count($results->getFiles()) > 0) {
                return $results->getFiles()[0]->getId();
            }

            $folderMetadata = new Drive\DriveFile([
                'name'     => $folderName,
                'mimeType' => 'application/vnd.google-apps.folder'
            ]);

            if ($parentId) {
                $folderMetadata->setParents([$parentId]);
            }

            $folder = $service->files->create($folderMetadata, ['fields' => 'id']);
            return $folder->id;

        } catch (\Exception $e) {
            log_message('error', 'Google Drive Folder Error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function downloadPdf($id)
    {
        $model  = new LetterModel();
        $letter = $model->find($id);

        if (!$letter || empty($letter['image_path'])) {
            return redirect()->back()->with('error', 'Letter or image not found.');
        }

        $imagePath = FCPATH . 'uploads/' . $letter['image_path'];

        if (!file_exists($imagePath)) {
            return redirect()->back()->with('error', 'Image file not found on server.');
        }

        $currentDate   = !empty($letter['modified_date']) ? $letter['modified_date'] : $letter['date_time'];
        $formattedDate = date('d-m-Y', strtotime($currentDate));
        $formattedTime = date('g:ia',  strtotime($currentDate));
        $formattedTime = str_replace(':', ';', $formattedTime);

        $cleanSubject = $this->cleanFileName($letter['subject']);
        if (empty($cleanSubject) || $cleanSubject === '_') $cleanSubject = 'document';

        $suffix   = !empty($letter['modified_date']) ? '_modified' : '';
        $filename = $cleanSubject . '_' . $formattedDate . '_' . $formattedTime . $suffix . '.pdf';

        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->SetCreator('Archive System');
        $pdf->SetAuthor('Letter Archive System');
        $pdf->SetTitle($letter['subject']);
        $pdf->SetSubject('Archived Letter');
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);

        // PAGE 1: Information Page
        $pdf->AddPage();

        $html  = '<div style="text-align: center; margin-bottom: 20px;">';
        $html .= '<h2 style="color: #2c3e50;">LETTER ARCHIVE SYSTEM</h2>';
        $html .= '<hr style="border: 1px solid #3498db; width: 50%;"></div>';
        $html .= '<h3 style="color: #2c3e50; margin-bottom: 15px;">' . htmlspecialchars($letter['subject']) . '</h3>';
        $html .= '<table cellpadding="5" style="margin-bottom: 20px;">';
        $html .= '<tr><td style="width: 30%; font-weight: bold;">Sender/Receiver:</td><td>' . htmlspecialchars($letter['sender_receiver']) . '</td></tr>';
        $html .= '<tr><td style="font-weight: bold;">Original Date:</td><td>' . date('F d, Y h:i A', strtotime($letter['date_time'])) . '</td></tr>';

        if (!empty($letter['modified_date'])) {
            $html .= '<tr><td style="font-weight: bold;">Last Modified:</td><td>' . date('F d, Y h:i A', strtotime($letter['modified_date'])) . '</td></tr>';
        }

        $html .= '<tr><td style="font-weight: bold;">Type:</td><td>' . htmlspecialchars($letter['letter_type']) . '</td></tr>';
        $html .= '<tr><td style="font-weight: bold;">Department:</td><td>' . (!empty($letter['department']) ? htmlspecialchars($letter['department']) : 'Not specified') . '</td></tr>';
        $html .= '<tr><td style="font-weight: bold;">Status:</td><td>' . ($letter['drive_id'] ? 'Synced to Google Drive' : 'Not Synced') . '</td></tr>';
        $html .= '</table>';
        $html .= '<h4 style="color: #2c3e50; margin-bottom: 10px;">Purpose/Description:</h4>';
        $html .= '<div style="border: 1px solid #ddd; padding: 15px; background-color: #f9f9f9; border-radius: 5px;">';
        $html .= '<p>' . nl2br(htmlspecialchars($letter['purpose'] ?? 'No description provided')) . '</p></div>';
        $html .= '<div style="margin-top: 30px; padding-top: 15px; border-top: 1px dashed #ccc; font-size: 10px; color: #7f8c8d;">';
        $html .= '<p>Generated on: ' . date('F d, Y h:i A') . '</p></div>';

        $pdf->writeHTML($html, true, false, true, false, '');

        // PAGE 2: Image Page
        $pdf->AddPage();

        $imageInfo = getimagesize($imagePath);
        if ($imageInfo) {
            $pageWidth    = $pdf->getPageWidth()  - 20;
            $pageHeight   = $pdf->getPageHeight() - 20;
            $ratio        = min($pageWidth / $imageInfo[0], $pageHeight / $imageInfo[1]);
            $displayWidth = $imageInfo[0] * $ratio;
            $x = ($pdf->getPageWidth() - $displayWidth) / 2;
            $y = ($pdf->GetY() + 20);

            $pdf->SetY(10);
            $pdf->SetFont('helvetica', 'B', 12);
            $pdf->Cell(0, 10, 'DOCUMENT IMAGE', 0, 1, 'C');
            $pdf->Image($imagePath, $x, $y, $displayWidth, $imageInfo[1] * $ratio, '', '', '', false, 300);
        }

        $pdf->Output($filename, 'D');
    }

    public function edit($id)
    {
        $model = new LetterModel();

        if ($this->request->getMethod() === 'POST') {
            $postData       = $this->request->getPost();
            $originalLetter = $model->find($id);

            $postData['service_id'] = $this->request->getPost('service_id');

            $modifiedDate = $this->request->getPost('modified_date');
            $postData['modified_date'] = !empty($modifiedDate)
                ? date('Y-m-d H:i:s', strtotime($modifiedDate))
                : date('Y-m-d H:i:s');

            $onlineEdit = $this->request->getPost('online_edit') === '1';
            $postData['online_edit'] = $onlineEdit ? 1 : 0;

            unset($postData['date_time']);

            // Update Google Drive sync logic
            if (!empty($originalLetter['drive_id'])) {
                $subjectChanged = ($originalLetter['subject'] !== $postData['subject']);
                $dateChanged    = ($originalLetter['modified_date'] !== $postData['modified_date']);

                if ($onlineEdit && ($subjectChanged || $dateChanged)) {
                    try {
                        $service = $this->getDriveService();
                        $service->files->delete($originalLetter['drive_id']);
                        $newDriveFileId = $this->updateDriveFile($id, $postData, $originalLetter['date_time']);
                        $postData['drive_id'] = $newDriveFileId;
                        $postData['status']   = 'synced';
                    } catch (\Exception $e) {
                        log_message('error', 'Google Drive Update Error: ' . $e->getMessage());
                        $postData['drive_id'] = $originalLetter['drive_id'];
                        $postData['status']   = 'resync_needed';
                    }
                } else if (!$onlineEdit && ($subjectChanged || $dateChanged)) {
                    $postData['status']   = 'resync_needed';
                    $postData['drive_id'] = $originalLetter['drive_id'];
                } else {
                    $postData['status']   = $originalLetter['status'] ?: 'not_synced';
                    $postData['drive_id'] = $originalLetter['drive_id'];
                }
            } else {
                $postData['status'] = 'not_synced';
            }

            if ($model->update($id, $postData)) {
                // Handle tags update
                $tagIds = $this->request->getPost('tag_ids');
                if (!empty($tagIds)) {
                    if (is_string($tagIds)) {
                        $tagIds = array_filter(explode(',', $tagIds));
                    } elseif (is_array($tagIds)) {
                        $tagIds = array_filter($tagIds);
                    }
                } else {
                    $tagIds = [];
                }

                $tagIds = array_filter(array_map('intval', $tagIds), fn($v) => $v > 0);

                log_message('debug', 'Updating tags for letter ' . $id . ' with IDs: ' . implode(',', $tagIds));

                $letterTagModel = new \App\Models\LetterTagModel();
                $letterTagModel->updateLetterTags($id, $tagIds);

                $message = $onlineEdit
                    ? 'Updated and synced to Google Drive.'
                    : 'Updated locally. Please connect to internet and resync to update Google Drive.';

                return redirect()->to('/letters/view/' . $id)->with('success', $message);
            } else {
                return redirect()->back()->with('error', 'Failed to update record.');
            }
        }

        $data['letter']      = $model->find($id);
        $data['services']    = $this->getServices();
        $data['departments'] = $this->getDepartments();

        $letterTagModel      = new \App\Models\LetterTagModel();
        $data['letter_tags'] = $letterTagModel->getTagsForLetter($id);

        $tagModel    = new \App\Models\TagModel();
        $data['tags'] = $tagModel->orderBy('name', 'ASC')->findAll();

        return view('letters/edit', $data);
    }

    public function resync($id)
    {
        $model  = new LetterModel();
        $letter = $model->find($id);

        if (!$letter) {
            return redirect()->back()->with('error', 'Letter not found.');
        }

        if ($letter['status'] !== 'resync_needed') {
            return redirect()->back()->with('info', 'No resync needed for this document.');
        }

        try {
            if (!empty($letter['drive_id'])) {
                try {
                    $service = $this->getDriveService();
                    $service->files->delete($letter['drive_id']);
                } catch (\Exception $e) {
                    log_message('info', 'Old Drive file not found during resync: ' . $e->getMessage());
                }
            }

            $postData = [
                'subject'       => $letter['subject'],
                'modified_date' => $letter['modified_date'] ?? $letter['date_time']
            ];

            $newDriveFileId = $this->updateDriveFile($id, $postData, $letter['date_time']);

            $model->update($id, [
                'drive_id'    => $newDriveFileId,
                'status'      => 'synced',
                'online_edit' => 1
            ]);

            return redirect()->back()->with('success', 'Document resynced to Google Drive successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Resync Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to resync: ' . $e->getMessage());
        }
    }

    private function updateDriveFile($letterId, $postData, $originalDate = null)
    {
        $model  = new LetterModel();
        $letter = $model->find($letterId);

        if (!$letter || empty($letter['image_path'])) {
            throw new \Exception('Letter or image not found.');
        }

        $imagePath = FCPATH . 'uploads/' . $letter['image_path'];

        if (!file_exists($imagePath)) {
            throw new \Exception('Image file not found on server.');
        }

        $currentDate = !empty($postData['modified_date']) ? $postData['modified_date'] : $originalDate;

        $tempPdfName = 'temp_edit_' . time() . '.pdf';
        $tempPdfPath = WRITEPATH . 'temp/' . $tempPdfName;

        if (!is_dir(WRITEPATH . 'temp/')) {
            mkdir(WRITEPATH . 'temp/', 0777, true);
        }

        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->SetCreator('Archive System');
        $pdf->SetTitle($postData['subject']);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->AddPage();
        $pdf->Image($imagePath, 10, 10, 190, 0, '', '', '', false, 300);
        $pdf->Output($tempPdfPath, 'F');

        $service = $this->getDriveService();

        $year  = date('Y', strtotime($currentDate));
        $month = date('F', strtotime($currentDate));

        $rootFolderId  = $this->findOrCreateFolder($service, "DICT - Document Track");
        $yearFolderId  = $this->findOrCreateFolder($service, $year,  $rootFolderId);
        $monthFolderId = $this->findOrCreateFolder($service, $month, $yearFolderId);

        $formattedDate = date('d/m/Y', strtotime($currentDate));
        $formattedTime = date('h:ia',  strtotime($currentDate));
        $fileName = $this->cleanFileName($postData['subject']) . '_' .
                    $formattedDate . '_' .
                    $formattedTime . '_modified.pdf';

        $fileMetadata = new Drive\DriveFile([
            'name'     => $fileName,
            'mimeType' => 'application/pdf',
            'parents'  => [$monthFolderId]
        ]);

        $content   = file_get_contents($tempPdfPath);
        $driveFile = $service->files->create($fileMetadata, [
            'data'       => $content,
            'mimeType'   => 'application/pdf',
            'uploadType' => 'multipart',
            'fields'     => 'id'
        ]);

        $driveFileId = $driveFile->id;

        if (file_exists($tempPdfPath)) unlink($tempPdfPath);

        return $driveFileId;
    }

    public function delete($id)
    {
        $model  = new LetterModel();
        $letter = $model->find($id);

        if (!$letter) {
            return redirect()->back()->with('error', 'Letter not found.');
        }

        $imagePath   = FCPATH . 'uploads/' . $letter['image_path'];
        $driveFileId = $letter['drive_id'] ?? null;

        try {
            if (!empty($driveFileId)) {
                try {
                    $service = $this->getDriveService();
                    $service->files->delete($driveFileId);
                    log_message('info', 'Deleted file from Google Drive: ' . $driveFileId);
                } catch (\Exception $e) {
                    log_message('error', 'Google Drive deletion failed: ' . $e->getMessage());
                }
            }

            if (!empty($letter['image_path']) && file_exists($imagePath)) {
                unlink($imagePath);
            }

            $model->delete($id);

            return redirect()->to('/dashboard')->with('success', 'Record deleted successfully from both local storage and Google Drive.');

        } catch (\Exception $e) {
            log_message('error', 'Deletion error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to delete record: ' . $e->getMessage());
        }
    }

    public function reserve($id)
    {
        $model = new LetterModel();
        $model->update($id, ['is_reserved' => 1, 'remarks' => 'Currently being processed']);
        return redirect()->back()->with('info', 'Letter has been marked as Reserved.');
    }

    public function syncNow($id)
    {
        $isAjax = $this->request->isAJAX();

        $model  = new LetterModel();
        $letter = $model->find($id);

        if (!$letter) {
            if ($isAjax) return $this->response->setJSON(['success' => false, 'message' => 'Letter not found.']);
            return redirect()->back()->with('error', 'Letter not found.');
        }

        if ($letter['drive_id'] && $letter['status'] === 'synced') {
            if ($isAjax) return $this->response->setJSON(['success' => true, 'message' => 'Letter is already synced to Google Drive.']);
            return redirect()->back()->with('info', 'Letter is already synced to Google Drive.');
        }

        try {
            if ($letter['status'] === 'resync_needed' && !empty($letter['drive_id'])) {
                try {
                    $service = $this->getDriveService();
                    $service->files->delete($letter['drive_id']);
                    log_message('info', 'Deleted old Drive file during resync: ' . $letter['drive_id']);
                } catch (\Exception $e) {
                    log_message('info', 'Old Drive file not found: ' . $e->getMessage());
                }
            }

            $imagePath = FCPATH . 'uploads/' . $letter['image_path'];

            if (!file_exists($imagePath)) {
                if ($isAjax) return $this->response->setJSON(['success' => false, 'message' => 'Image file not found on server.']);
                return redirect()->back()->with('error', 'Image file not found on server.');
            }

            $tempPdfName = 'temp_sync_' . time() . '.pdf';
            $tempPdfPath = WRITEPATH . 'temp/' . $tempPdfName;

            if (!is_dir(WRITEPATH . 'temp/')) {
                mkdir(WRITEPATH . 'temp/', 0777, true);
            }

            $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
            $pdf->SetCreator('Archive System');
            $pdf->SetTitle($letter['subject']);
            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);
            $pdf->AddPage();
            $pdf->Image($imagePath, 10, 10, 190, 0, '', '', '', false, 300);
            $pdf->Output($tempPdfPath, 'F');

            $service = $this->getDriveService();

            $currentDate = !empty($letter['modified_date']) ? $letter['modified_date'] : $letter['date_time'];
            $year        = date('Y', strtotime($currentDate));
            $month       = date('F', strtotime($currentDate));

            $rootFolderId  = $this->findOrCreateFolder($service, "DICT - Document Track");
            $yearFolderId  = $this->findOrCreateFolder($service, $year,  $rootFolderId);
            $monthFolderId = $this->findOrCreateFolder($service, $month, $yearFolderId);

            $formattedDate = date('d/m/Y', strtotime($currentDate));
            $formattedTime = date('h:ia',  strtotime($currentDate));
            $suffix   = !empty($letter['modified_date']) ? '_modified' : '';
            $fileName = $this->cleanFileName($letter['subject']) . '_' . $formattedDate . '_' . $formattedTime . $suffix . '.pdf';

            $fileMetadata = new Drive\DriveFile([
                'name'     => $fileName,
                'mimeType' => 'application/pdf',
                'parents'  => [$monthFolderId]
            ]);

            $content   = file_get_contents($tempPdfPath);
            $driveFile = $service->files->create($fileMetadata, [
                'data'       => $content,
                'mimeType'   => 'application/pdf',
                'uploadType' => 'multipart',
                'fields'     => 'id'
            ]);
            $driveFileId = $driveFile->id;

            if (file_exists($tempPdfPath)) unlink($tempPdfPath);

            $model->update($id, [
                'drive_id'    => $driveFileId,
                'status'      => 'synced',
                'online_edit' => 1
            ]);

            $message = ($letter['status'] === 'resync_needed')
                ? 'Letter resynced to Google Drive successfully.'
                : 'Letter synced to Google Drive successfully.';

            if ($isAjax) return $this->response->setJSON(['success' => true, 'message' => $message]);
            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            log_message('error', 'Sync Error: ' . $e->getMessage());

            if (isset($tempPdfPath) && file_exists($tempPdfPath)) unlink($tempPdfPath);

            if ($letter['status'] === 'resync_needed') {
                $model->update($id, ['status' => 'resync_needed', 'drive_id' => $letter['drive_id']]);
            }

            if ($isAjax) return $this->response->setJSON(['success' => false, 'message' => 'Failed to sync to Google Drive: ' . $e->getMessage()]);
            return redirect()->back()->with('error', 'Failed to sync to Google Drive. Please try again.');
        }
    }

    public function syncAll()
    {
        if ($this->request->isAJAX()) {
            $model = new LetterModel();

            $unsyncedLetters = $model->where('drive_id', null)
                                    ->orWhere('drive_id', '')
                                    ->orWhere('status', 'not_synced')
                                    ->orWhere('status', 'resync_needed')
                                    ->findAll();

            if (empty($unsyncedLetters)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'All letters are already synced.',
                    'results' => ['success' => 0, 'failed' => 0]
                ]);
            }

            $successCount = 0;
            $errorCount   = 0;

            foreach ($unsyncedLetters as $letter) {
                try {
                    if ($letter['status'] === 'resync_needed' && !empty($letter['drive_id'])) {
                        try {
                            $service = $this->getDriveService();
                            $service->files->delete($letter['drive_id']);
                        } catch (\Exception $e) {
                            // Ignore if old file doesn't exist
                        }
                    }

                    $imagePath = FCPATH . 'uploads/' . $letter['image_path'];
                    if (!file_exists($imagePath)) { $errorCount++; continue; }

                    $tempPdfName = 'temp_sync_all_' . $letter['id'] . '_' . time() . '.pdf';
                    $tempPdfPath = WRITEPATH . 'temp/' . $tempPdfName;

                    if (!is_dir(WRITEPATH . 'temp/')) mkdir(WRITEPATH . 'temp/', 0777, true);

                    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
                    $pdf->SetCreator('Archive System');
                    $pdf->SetTitle($letter['subject']);
                    $pdf->setPrintHeader(false);
                    $pdf->setPrintFooter(false);
                    $pdf->AddPage();
                    $pdf->Image($imagePath, 10, 10, 190, 0, '', '', '', false, 300);
                    $pdf->Output($tempPdfPath, 'F');

                    $service = $this->getDriveService();

                    $currentDate = !empty($letter['modified_date']) ? $letter['modified_date'] : $letter['date_time'];
                    $year        = date('Y', strtotime($currentDate));
                    $month       = date('F', strtotime($currentDate));

                    $rootFolderId  = $this->findOrCreateFolder($service, "DICT - Document Track");
                    $yearFolderId  = $this->findOrCreateFolder($service, $year,  $rootFolderId);
                    $monthFolderId = $this->findOrCreateFolder($service, $month, $yearFolderId);

                    $formattedDate = date('d/m/Y', strtotime($currentDate));
                    $formattedTime = date('h:ia',  strtotime($currentDate));
                    $suffix   = !empty($letter['modified_date']) ? '_modified' : '';
                    $fileName = $this->cleanFileName($letter['subject']) . '_' . $formattedDate . '_' . $formattedTime . $suffix . '.pdf';

                    $fileMetadata = new Drive\DriveFile([
                        'name'     => $fileName,
                        'mimeType' => 'application/pdf',
                        'parents'  => [$monthFolderId]
                    ]);

                    $content   = file_get_contents($tempPdfPath);
                    $driveFile = $service->files->create($fileMetadata, [
                        'data'       => $content,
                        'mimeType'   => 'application/pdf',
                        'uploadType' => 'multipart',
                        'fields'     => 'id'
                    ]);

                    $model->update($letter['id'], [
                        'drive_id'    => $driveFile->id,
                        'status'      => 'synced',
                        'online_edit' => 1
                    ]);
                    $successCount++;

                    if (file_exists($tempPdfPath)) unlink($tempPdfPath);

                } catch (\Exception $e) {
                    log_message('error', 'Sync All Error for letter ID ' . $letter['id'] . ': ' . $e->getMessage());
                    $errorCount++;
                    if ($letter['status'] === 'resync_needed') {
                        $model->update($letter['id'], ['status' => 'resync_needed', 'drive_id' => $letter['drive_id']]);
                    }
                    if (isset($tempPdfPath) && file_exists($tempPdfPath)) unlink($tempPdfPath);
                }
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => "Sync completed. Success: $successCount, Failed: $errorCount",
                'results' => ['success' => $successCount, 'failed' => $errorCount]
            ]);
        }

        return redirect()->to('/dashboard');
    }

    public function updateStatus($id, $status)
    {
        $model  = new LetterModel();
        $letter = $model->find($id);
        if (!$letter) return false;
        $allowedStatuses = ['not_synced', 'synced', 'resync_needed'];
        if (!in_array($status, $allowedStatuses)) return false;
        return $model->update($id, ['status' => $status]);
    }

    public function markSynced($id)
    {
        $model  = new LetterModel();
        $letter = $model->find($id);
        if (!$letter) return redirect()->back()->with('error', 'Letter not found.');
        if ($letter['drive_id']) {
            $model->update($id, ['status' => 'synced']);
            return redirect()->back()->with('success', 'Status updated to Synced.');
        } else {
            return redirect()->back()->with('warning', 'Cannot mark as synced without Google Drive file ID.');
        }
    }

    public function markResync($id)
    {
        $model = new LetterModel();
        if ($model->update($id, ['status' => 'resync_needed'])) {
            return redirect()->back()->with('success', 'Status updated to Resync Needed.');
        } else {
            return redirect()->back()->with('error', 'Failed to update status.');
        }
    }

    public function markNotSynced($id)
    {
        $model = new LetterModel();
        if ($model->update($id, ['status' => 'not_synced'])) {
            return redirect()->back()->with('success', 'Status updated to Not Synced.');
        } else {
            return redirect()->back()->with('error', 'Failed to update status.');
        }
    }

    /**
     * TEMPORARY TOOL: Use once to obtain a Refresh Token.
     * Visit: yoursite.com/letters/get_refresh_token
     */
    public function get_refresh_token()
    {
        $client = new Client();
        $client->setClientId($this->clientId);
        $client->setClientSecret($this->clientSecret);
        $client->setRedirectUri(base_url('letters/get_refresh_token'));
        $client->addScope(Drive::DRIVE_FILE);
        $client->setAccessType('offline');
        $client->setPrompt('select_account consent');

        if (!isset($_GET['code'])) {
            return redirect()->to($client->createAuthUrl());
        } else {
            $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
            echo "Your Refresh Token is: <br><b>" . ($token['refresh_token'] ?? 'Already Generated') . "</b><br>";
            echo "Copy this into your Controller's \$refreshToken variable.";
            exit;
        }
    }

    // ============ DEPARTMENT METHODS ============

    private function getDepartments()
    {
        $deptModel   = new \App\Models\DepartmentModel();
        $departments = $deptModel->orderBy('name', 'ASC')->findAll();
        if (empty($departments)) {
            $this->seedDefaultDepartments();
            $departments = $deptModel->orderBy('name', 'ASC')->findAll();
        }
        return $departments;
    }

    private function seedDefaultDepartments()
    {
        $defaultDepts = [
            ['name' => 'Office of the Governor', 'type' => 'provincial'],
            ['name' => 'Provincial Administrator\'s Office', 'type' => 'provincial'],
            ['name' => 'Provincial Planning and Development Office (PPDO)', 'type' => 'provincial'],
            ['name' => 'Provincial Budget Office', 'type' => 'provincial'],
            ['name' => 'Provincial Treasurer\'s Office', 'type' => 'provincial'],
            ['name' => 'Provincial Accounting Office', 'type' => 'provincial'],
            ['name' => 'Provincial Assessor\'s Office', 'type' => 'provincial'],
            ['name' => 'Provincial Human Resource Management Office (PHRMO)', 'type' => 'provincial'],
            ['name' => 'Provincial Engineering Office', 'type' => 'provincial'],
            ['name' => 'Provincial Health Office (PHO)', 'type' => 'provincial'],
            ['name' => 'Provincial Social Welfare and Development Office (PSWDO)', 'type' => 'provincial'],
            ['name' => 'Provincial Disaster Risk Reduction and Management Office (PDRRMO)', 'type' => 'provincial'],
            ['name' => 'Provincial Agriculture Office', 'type' => 'provincial'],
            ['name' => 'Provincial Environment and Natural Resources Office (PENRO)', 'type' => 'provincial'],
            ['name' => 'Provincial Tourism Office', 'type' => 'provincial'],
            ['name' => 'Department of Education (DepEd)', 'type' => 'national'],
            ['name' => 'Department of Health (DOH)', 'type' => 'national'],
            ['name' => 'Department of Social Welfare and Development (DSWD)', 'type' => 'national'],
            ['name' => 'Department of Agriculture (DA)', 'type' => 'national'],
            ['name' => 'Department of Environment and Natural Resources (DENR)', 'type' => 'national'],
            ['name' => 'Commission on Elections (COMELEC)', 'type' => 'national'],
            ['name' => 'Philippine Statistics Authority (PSA)', 'type' => 'national'],
            ['name' => 'Land Transportation Office (LTO)', 'type' => 'national'],
            ['name' => 'PhilHealth', 'type' => 'national'],
            ['name' => 'Social Security System (SSS)', 'type' => 'national'],
            ['name' => 'Pag-IBIG Fund', 'type' => 'national'],
            ['name' => 'Bureau of Fire Protection (BFP)', 'type' => 'national'],
            ['name' => 'Philippine National Police (PNP)', 'type' => 'national'],
            ['name' => 'Bureau of Jail Management and Penology (BJMP)', 'type' => 'national'],
            ['name' => 'Department of Public Works and Highways (DPWH)', 'type' => 'national'],
            ['name' => 'Department of Trade and Industry (DTI)', 'type' => 'national'],
            ['name' => 'Department of the Interior and Local Government (DILG)', 'type' => 'national'],
            ['name' => 'National Bureau of Investigation (NBI)', 'type' => 'national'],
            ['name' => 'Municipal Government of Mambajao', 'type' => 'municipal'],
            ['name' => 'Municipal Government of Mahinog', 'type' => 'municipal'],
            ['name' => 'Municipal Government of Guinsiliban', 'type' => 'municipal'],
            ['name' => 'Municipal Government of Sagay', 'type' => 'municipal'],
            ['name' => 'Municipal Government of Catarman', 'type' => 'municipal'],
            ['name' => 'Camiguin General Hospital', 'type' => 'institution'],
            ['name' => 'Rural Health Unit (RHU)', 'type' => 'institution'],
        ];
        $deptModel = new \App\Models\DepartmentModel();
        foreach ($defaultDepts as $dept) { $deptModel->insert($dept); }
    }

    private function saveDepartmentIfNew($departmentName)
    {
        if (empty($departmentName)) return;
        $deptModel = new \App\Models\DepartmentModel();
        $existing  = $deptModel->where('name', $departmentName)->first();
        if (!$existing) {
            $type      = 'provincial';
            $nameLower = strtolower($departmentName);
            if (strpos($nameLower, 'municipal') !== false) {
                $type = 'municipal';
            } elseif (strpos($nameLower, 'department') !== false || strpos($nameLower, 'bureau') !== false ||
                      in_array($nameLower, ['comelec','psa','lto','philhealth','sss','pag-ibig','bfp','pnp','bjmp','nbi'])) {
                $type = 'national';
            } elseif (strpos($nameLower, 'hospital') !== false || strpos($nameLower, 'school') !== false || strpos($nameLower, 'college') !== false) {
                $type = 'institution';
            }
            $deptModel->insert(['name' => $departmentName, 'type' => $type]);
        }
    }

    public function saveDepartment()
    {
        if ($this->request->getMethod() === 'POST') {
            $departmentName = $this->request->getJSON(true)['department_name'] ?? '';
            if (empty($departmentName)) {
                return $this->response->setJSON(['success' => false, 'message' => 'Department name is required']);
            }
            $deptModel = new \App\Models\DepartmentModel();
            $existing  = $deptModel->where('name', $departmentName)->first();
            if ($existing) {
                return $this->response->setJSON(['success' => true, 'message' => 'Department already exists']);
            }
            $type      = 'provincial';
            $nameLower = strtolower($departmentName);
            if (strpos($nameLower, 'municipal') !== false) {
                $type = 'municipal';
            } elseif (strpos($nameLower, 'department') !== false || strpos($nameLower, 'bureau') !== false ||
                      preg_match('/\b(comelec|psa|lto|philhealth|sss|pag-ibig|bfp|pnp|bjmp|nbi|dpwh|dti|dilg)\b/', $nameLower)) {
                $type = 'national';
            } elseif (preg_match('/\b(hospital|school|college|university|rhu)\b/', $nameLower)) {
                $type = 'institution';
            }
            $deptModel->insert(['name' => $departmentName, 'type' => $type]);
            return $this->response->setJSON(['success' => true, 'message' => 'Department saved successfully']);
        }
        return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
    }

    // ============ SERVICE METHODS ============

    private function getServices()
    {
        $serviceModel = new \App\Models\ServiceModel();
        $services     = $serviceModel->orderBy('name', 'ASC')->findAll();
        if (empty($services)) {
            $serviceModel->seedDefaultServices();
            $services = $serviceModel->orderBy('name', 'ASC')->findAll();
        }
        return $services;
    }

    private function saveServiceIfNew($serviceName)
    {
        if (empty($serviceName)) return;
        $serviceModel = new \App\Models\ServiceModel();
        $existing     = $serviceModel->where('name', $serviceName)->first();
        if (!$existing) { $serviceModel->insert(['name' => $serviceName]); }
    }

    public function saveService()
    {
        if ($this->request->getMethod() === 'POST') {
            $serviceName = $this->request->getJSON(true)['service_name'] ?? '';
            if (empty($serviceName)) {
                return $this->response->setJSON(['success' => false, 'message' => 'Service name is required']);
            }
            $serviceModel = new \App\Models\ServiceModel();
            $existing     = $serviceModel->where('name', $serviceName)->first();
            if ($existing) {
                return $this->response->setJSON(['success' => true, 'message' => 'Service already exists', 'id' => $existing['id'], 'name' => $existing['name']]);
            }
            $serviceModel->insert(['name' => $serviceName]);
            $newId = $serviceModel->insertID();
            return $this->response->setJSON(['success' => true, 'message' => 'Service saved successfully', 'id' => $newId, 'name' => $serviceName]);
        }
        return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
    }

    // ============ TAG METHODS ============

    public function getTags()
    {
        $tagModel = new TagModel();
        return $tagModel->orderBy('name', 'ASC')->findAll();
    }

    public function searchTags()
    {
        if ($this->request->isAJAX()) {
            $search   = $this->request->getGet('q') ?? '';
            $tagModel = new TagModel();
            $tags = !empty($search)
                ? $tagModel->like('name', $search)->orderBy('name', 'ASC')->findAll()
                : $tagModel->orderBy('name', 'ASC')->findAll();
            return $this->response->setJSON(['success' => true, 'tags' => $tags]);
        }
        return $this->response->setJSON(['success' => false]);
    }

    public function createTag()
    {
        if ($this->request->isAJAX()) {
            $tagName  = $this->request->getJSON(true)['name'] ?? '';
            if (empty($tagName)) {
                return $this->response->setJSON(['success' => false, 'message' => 'Tag name is required']);
            }
            $tagModel = new TagModel();
            $existing = $tagModel->where('name', $tagName)->first();
            if ($existing) {
                return $this->response->setJSON(['success' => true, 'tag' => $existing, 'message' => 'Tag already exists']);
            }
            $tagModel->insert(['name' => $tagName]);
            $newTag = $tagModel->find($tagModel->getInsertID());
            return $this->response->setJSON(['success' => true, 'tag' => $newTag, 'message' => 'Tag created successfully']);
        }
        return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
    }

    public function oauth2callback()
{
    $client = new Client();
    $client->setClientId($this->clientId);
    $client->setClientSecret($this->clientSecret);
    $client->setRedirectUri(base_url('oauth2callback'));
    $client->addScope(Drive::DRIVE_FILE);
    $client->setAccessType('offline');
    $client->setPrompt('select_account consent');

    if (!isset($_GET['code'])) {
        return redirect()->to($client->createAuthUrl());
    } else {
        $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
        echo "Your Refresh Token is: <br><b>" . ($token['refresh_token'] ?? 'Already Generated — check if one exists') . "</b><br>";
        echo "Copy this into your Controller's \$refreshToken variable.";
        exit;
    }
}
}