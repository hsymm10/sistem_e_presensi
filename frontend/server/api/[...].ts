import { defineEventHandler, readBody, getHeaders, getQuery } from 'h3'
import axios from 'axios'

export default defineEventHandler(async (event) => {
  console.log('---> PROXY HANDLER MATCHED:', event.node.req.method, event.path)
  const targetUrl = `http://127.0.0.1:8000${event.path}`
  const method = event.node.req.method
  const headers = getHeaders(event)
  
  // Sanitize headers case-insensitively
  const cleanHeaders: Record<string, string> = {}
  for (const [key, value] of Object.entries(headers)) {
    const lowerKey = key.toLowerCase()
    if (lowerKey !== 'host' && !lowerKey.startsWith('content-') && lowerKey !== 'transfer-encoding') {
      if (value !== undefined) {
        cleanHeaders[lowerKey] = Array.isArray(value) ? value.join(', ') : value
      }
    }
  }

  let body = undefined
  if (method !== 'GET' && method !== 'HEAD') {
    try {
      body = await readBody(event)
    } catch (e) {
      // Request has no parseable body
    }
  }

  try {
    const response = await axios({
      url: targetUrl,
      method: method as any,
      headers: cleanHeaders,
      params: getQuery(event),
      data: body,
      responseType: 'arraybuffer',
      adapter: 'http', // Force Node http adapter to completely bypass undici/fetch
      validateStatus: () => true // Allow all status codes (like 401, 403, 500) to pass through without throwing
    })

    // Forward status code
    event.node.res.statusCode = response.status

    // Forward response headers
    for (const [key, value] of Object.entries(response.headers)) {
      if (key.toLowerCase() !== 'transfer-encoding') {
        event.node.res.setHeader(key, value as string)
      }
    }

    return response.data
  } catch (error: any) {
    console.error(`[Proxy Error with Axios] Failed to proxy ${event.path}:`, error.message)
    event.node.res.statusCode = error.response?.status || 500
    return error.response?.data || { message: error.message || 'Internal Server Error' }
  }
})
