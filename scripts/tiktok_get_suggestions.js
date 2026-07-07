/**
 * TikTok Product Suggestions Script
 * Fetches the shop's product list from TikTok Shop API and returns
 * results filtered by an optional keyword.
 *
 * Usage: node tiktok_get_suggestions.js [keyword]
 */

const path = require('path');

// Resolve the node_modules location relative to this script's directory
const nodeModulesPath = path.resolve(__dirname, '..', 'node_modules');

const { TiktokModule } = require(path.join(nodeModulesPath, 'shopee-tiktokshops-lazada-api'));
const TiktokHelper = require(path.join(nodeModulesPath, 'shopee-tiktokshops-lazada-api', 'dist', 'module', 'tiktokshops', 'common', 'helper'));
const { TIKTOK_END_POINT } = require(path.join(nodeModulesPath, 'shopee-tiktokshops-lazada-api', 'dist', 'module', 'tiktokshops', 'common', 'constant'));

// TikTok Configuration - Update these with real credentials
const config = {
  appKey: '1234567890',
  appSecret: '1234567890',
  shopId: '1234567890',
  shopCipher: '1234567890',
  accessToken: '1234567890',
};

const tiktok = new TiktokModule(config);

async function getSuggestions(keyword) {
  try {
    // First, try to get the product list via the TikTok API search endpoint
    const timestamp = Math.floor(Date.now() / 1000);
    const commonParam = TiktokHelper.commonParameter2(config, timestamp);

    // Build the search request body
    const body = {
      page_size: 20,
      search_status: 4, // 4 = LIVE/active products
    };

    // Generate the signed URL for the search endpoint
    const searchPath = '/product/202309/products/search';
    const url = TiktokHelper.genURLwithSignature(searchPath, commonParam, config, body);
    const headers = TiktokHelper.getHeaders(config);

    const response = await TiktokHelper.httpPost(url, body, headers);

    // Handle a successful response from TikTok API
    if (response && response.data && response.data.products && Array.isArray(response.data.products)) {
      let products = response.data.products;

      // Filter by keyword if provided (client-side filtering as a fallback)
      if (keyword && keyword.length > 0) {
        const keywordLower = keyword.toLowerCase();
        products = products.filter(p =>
          p.title && p.title.toLowerCase().includes(keywordLower)
        );
      }

      // Map to a clean format for the frontend
      return products.slice(0, 15).map(p => ({
        id: p.id || '',
        name: p.title || 'Unnamed Product',
        price: (p.skus && p.skus[0] && p.skus[0].price)
          ? parseFloat(p.skus[0].price.sale_price || 0)
          : 0,
        currency: (p.skus && p.skus[0] && p.skus[0].price)
          ? (p.skus[0].price.currency || 'PHP')
          : 'PHP',
        status: p.status || 'ACTIVE',
      }));
    }

    // If the API returns an error code (e.g., invalid credentials), log it
    if (response && response.code !== undefined && response.code !== 0) {
      process.stderr.write(`TikTok API Error [${response.code}]: ${response.message || 'Unknown error'}\n`);
    }

    return [];
  } catch (error) {
    process.stderr.write(`Error fetching suggestions: ${error.message}\n`);
    return [];
  }
}

// Read keyword from command line argument
const keyword = process.argv[2] || '';

getSuggestions(keyword)
  .then(suggestions => {
    // Output clean JSON to stdout (consumed by PHP)
    process.stdout.write(JSON.stringify(suggestions));
  })
  .catch(err => {
    process.stderr.write(`Fatal error: ${err.message}\n`);
    // Output empty array so the PHP side doesn't break
    process.stdout.write(JSON.stringify([]));
  });
