<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config\GreetingRules;
use App\Core\{Csrf, Request, Response, Session, View};
use App\Models\{ContentFormat, DeploymentMoment, Fixture, Greeting, MatchMoment, Member, MessageCategory};

/**
 * Flujo público de compra de saludos para la pantalla gigante del
 * Estadio Campeón del Siglo. No requiere sesión: el usuario siempre
 * ingresa sus datos (cédula, nombre, apellido) en el formulario.
 */
class GreetingController
{
    public function wizard(): void
    {
        $matches   = (new Fixture())->upcoming();
        $categories = (new MessageCategory())->active();
        $moments    = (new DeploymentMoment())->active();
        $formats    = (new ContentFormat())->active();
        $matchMoments = (new MatchMoment())->allWithMoment();

        View::render('greetings/wizard', [
            'title'      => 'Enviá tu saludo a la pantalla del Estadio',
            'csrf'       => Csrf::field(),
            'matches'    => $matches,
            'categories' => $categories,
            'moments'    => $moments,
            'formats'    => $formats,
            'wizardData' => json_encode([
                'matches'       => array_map(fn($m) => [
                    'id'        => (int) $m['id'],
                    'homeTeam'  => $m['home_team'],
                    'awayTeam'  => $m['away_team'],
                    'date'      => $m['match_date'],
                ], $matches),
                'categories'    => array_map(fn($c) => [
                    'id'   => (int) $c['id'],
                    'name' => $c['name'],
                    'icon' => $c['icon'],
                    'description' => $c['description'],
                ], $categories),
                'moments'       => array_map(fn($mo) => [
                    'id'   => (int) $mo['id'],
                    'slug' => $mo['slug'],
                    'name' => $mo['name'],
                ], $moments),
                'formats'       => array_map(fn($f) => [
                    'id'            => (int) $f['id'],
                    'code'          => $f['code'],
                    'name'          => $f['name'],
                    'mediaType'     => $f['media_type'],
                    'priceExtra'    => (float) $f['price_extra'],
                    'maxTextChars'  => (int) $f['max_text_chars'],
                ], $formats),
                'matchMoments'  => array_map(fn($mm) => [
                    'matchId'        => (int) $mm['match_id'],
                    'momentId'       => (int) $mm['moment_id'],
                    'momentSlug'     => $mm['moment_slug'],
                    'available'      => max(0, (int) $mm['quantity'] - (int) $mm['slots_used']),
                    'priceMember'    => (float) $mm['price_member'],
                    'priceNonMember' => (float) $mm['price_non_member'],
                ], $matchMoments),
                'rules'         => GreetingRules::toJsArray(),
                'urls'          => [
                    'lookup' => APP_URL . '/?action=saludos.lookup',
                    'submit' => APP_URL . '/?action=saludos.submit',
                ],
            ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
        ], 'public');
    }

    /**
     * AJAX: resuelve si una cédula corresponde a un socio activo.
     * Placeholder hasta integrar el padrón real de socios del club.
     */
    public function lookupMember(): void
    {
        Csrf::verifyRequest();

        $documentId = Request::post('document_id', '');
        $documentId = preg_replace('/\D/', '', (string) $documentId);

        if ($documentId === '' || strlen($documentId) < 6) {
            Response::json(['error' => 'Cédula inválida.'], 422);
        }

        $isMember = (new Member())->isMember($documentId);
        Response::json(['is_member' => $isMember]);
    }

    public function submit(): void
    {
        Csrf::verifyRequest();

        $data   = Request::all();
        $errors = [];

        $documentId = preg_replace('/\D/', '', (string) ($data['document_id'] ?? ''));
        $firstName  = trim((string) ($data['first_name'] ?? ''));
        $lastName   = trim((string) ($data['last_name'] ?? ''));
        $matchId    = (int) ($data['match_id'] ?? 0);
        $categoryId = (int) ($data['category_id'] ?? 0);
        $momentId   = (int) ($data['moment_id'] ?? 0);
        $formatId   = (int) ($data['content_format_id'] ?? 0);
        $messageText = trim((string) ($data['message_text'] ?? ''));

        if (strlen($documentId) < 6 || strlen($documentId) > 12) {
            $errors[] = 'Ingresá una cédula válida.';
        }
        if ($firstName === '' || $lastName === '') {
            $errors[] = 'Nombre y apellido son obligatorios.';
        }

        $match    = $matchId ? (new Fixture())->findById($matchId) : null;
        $category = $categoryId ? (new MessageCategory())->findById($categoryId) : null;
        $moment   = $momentId ? (new DeploymentMoment())->findById($momentId) : null;
        $format   = $formatId ? (new ContentFormat())->findById($formatId) : null;

        if (!$match || !$match['is_active']) {
            $errors[] = 'Elegí un partido válido.';
        }
        if (!$category || !$category['is_active']) {
            $errors[] = 'Elegí un tipo de mensaje válido.';
        }
        if (!$moment || !$moment['is_active']) {
            $errors[] = 'Elegí el momento de despliegue (antes del partido o entretiempo).';
        }
        if (!$format || !$format['is_active']) {
            $errors[] = 'Elegí el formato de tu saludo.';
        }

        $matchMomentModel = new MatchMoment();
        $matchMoment = ($match && $moment) ? $matchMomentModel->find($matchId, $momentId) : null;
        if ($match && $moment && !$matchMoment) {
            $errors[] = 'Ese momento no está disponible para el partido elegido.';
        }
        if ($matchMoment && (int) $matchMoment['quantity'] - (int) $matchMoment['slots_used'] <= 0) {
            $errors[] = 'Ya no quedan cupos disponibles para ese partido y momento.';
        }

        if ($format) {
            $maxChars = (int) $format['max_text_chars'];
            if ($messageText === '') {
                $errors[] = 'El mensaje de texto es obligatorio.';
            } elseif (mb_strlen($messageText) > $maxChars) {
                $errors[] = "El texto supera el máximo de {$maxChars} caracteres para este formato.";
            }
        }

        $mediaPath = null;
        $mediaOriginalName = null;

        if (empty($errors) && $format && $format['media_type'] !== 'none') {
            [$mediaPath, $mediaOriginalName, $mediaErrors] = $this->handleMediaUpload($format['media_type']);
            $errors = array_merge($errors, $mediaErrors);
        }

        if (!empty($errors)) {
            Session::flash('error', implode(' ', $errors));
            Response::redirect('saludos');
        }

        $isMember = (new Member())->isMember($documentId);

        if (!$matchMomentModel->reserveSlot($matchId, $momentId)) {
            Session::flash('error', 'Ya no quedan cupos disponibles para ese partido y momento.');
            Response::redirect('saludos');
        }

        $price = ($isMember ? (float) $matchMoment['price_member'] : (float) $matchMoment['price_non_member'])
               + (float) $format['price_extra'];

        try {
            $greetingModel = new Greeting();
            $reference = Greeting::generateReferenceCode();

            $greetingId = $greetingModel->create([
                'reference_code'       => $reference,
                'document_id'          => $documentId,
                'first_name'           => $firstName,
                'last_name'            => $lastName,
                'is_member'            => $isMember,
                'match_id'             => $matchId,
                'category_id'          => $categoryId,
                'moment_id'            => $momentId,
                'content_format_id'    => $formatId,
                'message_text'         => $messageText,
                'media_path'           => $mediaPath,
                'media_original_name'  => $mediaOriginalName,
                'price'                => $price,
                'status'               => 'pending_payment',
            ]);
        } catch (\Throwable $e) {
            $matchMomentModel->releaseSlot($matchId, $momentId);
            Session::flash('error', 'No pudimos registrar tu saludo. Intentá nuevamente.');
            Response::redirect('saludos');
        }

        Response::redirect('saludos.pago', ['ref' => $reference]);
    }

    public function payment(): void
    {
        $reference = Request::get('ref', '');
        $greeting  = $this->findOrFail($reference);

        if ($greeting['status'] !== 'pending_payment') {
            Response::redirect('saludos.confirmacion', ['ref' => $reference]);
        }

        View::render('greetings/payment', [
            'title'    => 'Pagá tu saludo',
            'csrf'     => Csrf::field(),
            'greeting' => $greeting,
        ], 'public');
    }

    /**
     * Confirmación de pago (stub). La plataforma se integrará con la
     * pasarela de pagos ya existente del club; por ahora se simula la
     * confirmación inmediata de la transacción.
     */
    public function confirmPayment(): void
    {
        Csrf::verifyRequest();

        $reference = Request::post('ref', '');
        $greeting  = $this->findOrFail($reference);

        if ($greeting['status'] === 'pending_payment') {
            $mockPaymentRef = 'SIM-' . strtoupper(bin2hex(random_bytes(5)));
            (new Greeting())->markPaid((int) $greeting['id'], $mockPaymentRef);
        }

        Response::redirect('saludos.confirmacion', ['ref' => $reference]);
    }

    public function confirmation(): void
    {
        $reference = Request::get('ref', '');
        $greeting  = $this->findOrFail($reference);

        View::render('greetings/confirmation', [
            'title'    => 'Saludo confirmado',
            'greeting' => $greeting,
            'statusLabels' => Greeting::STATUS_LABELS,
        ], 'public');
    }

    // ---- Helpers privados ----

    private function findOrFail(string $reference): array
    {
        $greeting = $reference !== '' ? (new Greeting())->findByReference($reference) : null;
        if ($greeting === null) {
            Response::abort(404, 'No encontramos ese saludo.');
        }
        return $greeting;
    }

    /**
     * Valida y guarda el archivo adjunto (imagen o video) según el
     * formato de contenido elegido. Devuelve [path, originalName, errors].
     */
    private function handleMediaUpload(string $mediaType): array
    {
        if (empty($_FILES['media']) || ($_FILES['media']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return [null, null, ['Adjuntá una ' . ($mediaType === 'image' ? 'foto' : 'video') . ' para este formato.']];
        }

        $file = $_FILES['media'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [null, null, ['Hubo un problema al subir el archivo. Intentá de nuevo.']];
        }

        $errors = [];
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if ($mediaType === 'image') {
            if (!in_array($extension, GreetingRules::IMAGE_EXTENSIONS, true)
                || !in_array($file['type'], GreetingRules::IMAGE_MIME_TYPES, true)) {
                $errors[] = 'Formato de imagen no permitido. Usá JPG, PNG o WEBP.';
            }
            if ($file['size'] > GreetingRules::IMAGE_MAX_BYTES) {
                $errors[] = 'La imagen supera el peso máximo permitido.';
            }
            $dimensions = @getimagesize($file['tmp_name']);
            if ($dimensions === false) {
                $errors[] = 'No pudimos leer la imagen. Probá con otro archivo.';
            } else {
                [$width, $height] = $dimensions;
                if ($width < GreetingRules::IMAGE_MIN_WIDTH || $height < GreetingRules::IMAGE_MIN_HEIGHT) {
                    $errors[] = 'La imagen no cumple la resolución mínima requerida (' .
                        GreetingRules::IMAGE_MIN_WIDTH . 'x' . GreetingRules::IMAGE_MIN_HEIGHT . ').';
                }
                $ratio = $height > 0 ? $width / $height : 0;
                if (abs($ratio - GreetingRules::IMAGE_ASPECT_RATIO) > GreetingRules::IMAGE_ASPECT_TOLERANCE) {
                    $errors[] = 'La imagen debe tener una relación de aspecto 16:9 (como la pantalla del Estadio).';
                }
            }
        } else {
            if (!in_array($extension, GreetingRules::VIDEO_EXTENSIONS, true)
                || !in_array($file['type'], GreetingRules::VIDEO_MIME_TYPES, true)) {
                $errors[] = 'Formato de video no permitido. Usá MP4, MOV o WEBM.';
            }
            if ($file['size'] > GreetingRules::VIDEO_MAX_BYTES) {
                $errors[] = 'El video supera el peso máximo permitido.';
            }
            // Duración y resolución del video se validan en el navegador
            // (metadata HTML5) y se recciben en estos campos ocultos, ya
            // que PHP no trae soporte nativo para inspeccionar video sin
            // una extensión adicional (ej. ffmpeg).
            $duration = (float) Request::post('media_duration', 0);
            $width    = (int) Request::post('media_width', 0);
            $height   = (int) Request::post('media_height', 0);

            if ($duration > 0 && $duration > GreetingRules::VIDEO_MAX_SECONDS) {
                $errors[] = 'El video supera la duración máxima de ' . GreetingRules::VIDEO_MAX_SECONDS . ' segundos.';
            }
            if ($width > 0 && $height > 0) {
                if ($width < GreetingRules::VIDEO_MIN_WIDTH || $height < GreetingRules::VIDEO_MIN_HEIGHT) {
                    $errors[] = 'El video no cumple la resolución mínima requerida (' .
                        GreetingRules::VIDEO_MIN_WIDTH . 'x' . GreetingRules::VIDEO_MIN_HEIGHT . ').';
                }
                $ratio = $width / $height;
                if (abs($ratio - GreetingRules::VIDEO_ASPECT_RATIO) > GreetingRules::VIDEO_ASPECT_TOLERANCE) {
                    $errors[] = 'El video debe tener una relación de aspecto 16:9 (como la pantalla del Estadio).';
                }
            }
        }

        if (!empty($errors)) {
            return [null, null, $errors];
        }

        $uploadDir = ROOT_PATH . '/public/' . GreetingRules::UPLOAD_SUBDIR . '/' . date('Y-m');
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            return [null, null, ['No pudimos guardar el archivo. Intentá de nuevo.']];
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extension;
        $destination = $uploadDir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            return [null, null, ['No pudimos guardar el archivo. Intentá de nuevo.']];
        }

        $relativePath = GreetingRules::UPLOAD_SUBDIR . '/' . date('Y-m') . '/' . $filename;
        return [$relativePath, $file['name'], []];
    }
}
