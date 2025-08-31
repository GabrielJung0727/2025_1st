const express = require('express');
const http = require('http');
const socketIo = require('socket.io');
const { saveLogToMongo } = require('./mongo');

const app = express();
const server = http.createServer(app);
const io = socketIo(server);
app.use(express.static('public'));

io.on('connection', (socket) => {
  console.log('✅ New client connected');

  socket.on('user_event', (data) => {
    console.log('📥 Received event:', data);
    saveLogToMongo(data); // MongoDB 저장
    io.emit('live_update', data); // 실시간 차트 브로드캐스트
  });

  socket.on('disconnect', () => {
    console.log('❌ Client disconnected');
  });
});

server.listen(3000, () => {
  console.log('🚀 Server running at http://localhost:3000');
});