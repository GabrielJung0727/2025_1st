const { MongoClient } = require('mongodb');
const uri = 'mongodb://localhost:27017';
const client = new MongoClient(uri);
const dbName = 'bigdata';

async function saveLogToMongo(data) {
  try {
    await client.connect();
    const db = client.db(dbName);
    const logs = db.collection('logs');
    await logs.insertOne(data);
  } catch (err) {
    console.error('❌ MongoDB Save Error:', err);
  }
}

module.exports = { saveLogToMongo };