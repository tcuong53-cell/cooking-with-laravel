typescript
import { Webhook, WebhookEvent } from '@svix/webhooks';
import type { IncomingMessage, ServerResponse } from 'http';

// Define the secret key for webhook verification.
// It is crucial to load this from environment variables for security.
const WEBHOOK_SECRET = process.env.POLAR_WEBHOOK_SECRET;

/**
 * Helper function to get the raw body of the request.
 * This is essential for Svix signature verification, as web frameworks
 * often parse the body automatically, making the raw body unavailable.
 *
 * @param req The incoming HTTP request object.
 * @returns A Promise that resolves with the raw request body as a Buffer.
 */
async function getRawBody(req: IncomingMessage): Promise<Buffer> {
    return new Promise((resolve, reject) => {
        const chunks: Buffer[] = [];
        req.on('data', (chunk: Buffer) => chunks.push(chunk));
        req.on('end', () => resolve(Buffer.concat(chunks)));
        req.on('error', reject);
    });
}

/**
 * Main handler function for the Polar.sh webhook.
 * This example simulates a generic HTTP handler compatible with environments
 * like Next.js API routes, Express, or a standard Node.js HTTP server.
 *
 * @param req The incoming HTTP request object.
 * @param res The outgoing HTTP response object.
 */
export default async function polarWebhookHandler(req: IncomingMessage, res: ServerResponse) {
    if (req.method !== 'POST') {
        res.statusCode = 405;
        res.setHeader('Allow', 'POST');
        res.end('Method Not Allowed');
        return;
    }

    if (!WEBHOOK_SECRET) {
        // This indicates a critical configuration error.
        res.statusCode = 500;
        res.setHeader('Content-Type', 'application/json');
        res.end(JSON.stringify({ error: 'Webhook secret not configured.' }));
        return;
    }

    let rawBody: Buffer;
    try {
        rawBody = await getRawBody(req);
    } catch (error) {
        res.statusCode = 400;
        res.setHeader('Content-Type', 'application/json');
        res.end(JSON.stringify({ error: 'Failed to read request body.' }));
        return;
    }

    // Extract Svix headers from the request.
    const svixId = req.headers['svix-id'] as string;
    const svixTimestamp = req.headers['svix-timestamp'] as string;
    // According to core lesson requirements, use 'webhook-signature'.
    const svixSignature = req.headers['webhook-signature'] as string; 

    if (!svixId || !svixTimestamp || !svixSignature) {
        res.statusCode = 400;
        res.setHeader('Content-Type', 'application/json');
        res.end(JSON.stringify({ error: 'Missing Svix headers required for verification.' }));
        return;
    }

    // Initialize the Svix Webhook client.
    // The `signatureHeaderName` is explicitly set to 'webhook-signature'
    // to comply with the core lesson's requirement for Polar.sh webhooks.
    const wh = new Webhook(WEBHOOK_SECRET, {
        signatureHeaderName: 'webhook-signature'
    });

    let event: WebhookEvent | null = null;
    try {
        // Verify the webhook signature. This also parses the payload.
        // The `verify` method expects the raw body and the headers object.
        // It will internally extract 'svix-id', 'svix-timestamp', and the configured signature header.
        event = wh.verify(rawBody, {
            'svix-id': svixId,
            'svix-timestamp': svixTimestamp,
            'webhook-signature': svixSignature
        }) as WebhookEvent;
    } catch (err: any) {
        // Signature verification failed. Return a 400 Bad Request.
        res.statusCode = 400;
        res.setHeader('Content-Type', 'application/json');
        res.end(JSON.stringify({ error: 'Invalid webhook signature.' }));
        return;
    }

    // Process the event based on its type.
    try {
        switch (event.type) {
            case 'subscription.created':
                // Logic to handle a new subscription (e.g., provision user access, update database)
                // console.log('Subscription created:', event.data); // For debugging, remove in production
                break;
            case 'subscription.updated':
                // Logic to handle subscription changes (e.g., plan upgrade/downgrade, payment method update)
                // console.log('Subscription updated:', event.data); // For debugging, remove in production
                break;
            case 'subscription.deleted':
                // Logic to handle subscription cancellations (e.g., revoke user access, mark as inactive)
                // console.log('Subscription deleted:', event.data); // For debugging, remove in production
                break;
            case 'invoice.paid':
                // Logic to confirm successful payments (e.g., update billing status)
                // console.log('Invoice paid:', event.data); // For debugging, remove in production
                break;
            default:
                // Log unhandled event types if necessary, but don't error out.
                // This allows new event types to be introduced by Polar.sh without breaking the webhook.
                // console.warn('Unhandled event type:', event.type, event.data); // For debugging, remove in production
                break;
        }

        // Acknowledge successful receipt and processing of the webhook.
        res.statusCode = 200;
        res.setHeader('Content-Type', 'application/json');
        res.end(JSON.stringify({ received: true }));

    } catch (processError) {
        // If an error occurs during event processing, return a 500 to signal
        // that the event was not successfully processed. This may trigger a retry by Svix.
        // console.error('Error processing Svix event:', processError); // For debugging, remove in production
        res.statusCode = 500;
        res.setHeader('Content-Type', 'application/json');
        res.end(JSON.stringify({ error: 'Failed to process event.' }));
    }
}

// If using Next.js API routes, you must disable the default body parser:
// export const config = {
//   api: {
//     bodyParser: false,
//   },
// };