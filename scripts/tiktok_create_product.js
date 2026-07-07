const { TiktokModule } = require('shopee-tiktokshops-lazada-api');

// Provided TikTok Configuration
const tiktok = new TiktokModule({
  appKey: '1234567890',
  appSecret: '1234567890',
  shopId: '1234567890',
  shopCipher: '1234567890',
  accessToken: '1234567890',
});

// Read product data from stdin
let inputData = '';
process.stdin.on('data', (chunk) => {
  inputData += chunk;
});

process.stdin.on('end', async () => {
  if (!inputData) {
    console.error(JSON.stringify({ success: false, error: 'No input data provided' }));
    process.exit(1);
  }

  try {
    const productData = JSON.parse(inputData);
    
    // Map internal product data to TikTok schema
    // Note: These are example values; in a real integration, you'd need more specific mapping
    const tiktokPayload = {
      title: productData.name,
      description: productData.name + " - Managed by Reyal Solutions",
      category_id: productData.category_id || '600001', // Example category
      main_images: [
        { uri: 'https://placehold.co/600x600?text=' + encodeURIComponent(productData.name) }
      ],
      package_weight: {
        unit: 'KG',
        value: '1'
      },
      package_dimensions: {
        height: '10',
        length: '10',
        width: '10',
        unit: 'CM'
      },
      skus: [
        {
          seller_sku: productData.order_number || 'SKU-' + Date.now(),
          price: {
            amount: productData.price.toString(),
            currency: 'PHP'
          },
          inventory: [
            {
              quantity: parseInt(productData.quantity) || 1,
              warehouse_id: '7494624376520870030' // Example warehouse ID
            }
          ]
        }
      ]
    };

    const response = await tiktok.createProduct(tiktokPayload);
    console.log(JSON.stringify({ success: true, tiktok_response: response }));
  } catch (error) {
    console.error(JSON.stringify({ success: false, error: error.message }));
    process.exit(1);
  }
});
