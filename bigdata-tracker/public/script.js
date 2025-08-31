let map = L.map('map').setView([37.5665, 126.9780], 6); // 서울 기본 위치

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: 'ⓒ OpenStreetMap',
}).addTo(map);

function getRandomLocation() {
  // 대한민국 범위 내 랜덤 좌표 생성
  const lat = 33 + Math.random() * (38 - 33); // 위도
  const lng = 124 + Math.random() * (132 - 124); // 경도
  return [lat, lng];
}

function track() {
  const phone = document.getElementById("phoneInput").value;
  if (!phone.match(/^010-\d{4}-\d{4}$/)) {
    alert("전화번호 형식은 010-XXXX-XXXX 입니다!");
    return;
  }

  const [lat, lng] = getRandomLocation();

  const marker = L.marker([lat, lng]).addTo(map);
  marker.bindPopup(`<b>${phone}</b><br>📍 현재 위치 추정됨`).openPopup();

  map.setView([lat, lng], 13);

  animatePing(lat, lng);
}

function animatePing(lat, lng) {
  const div = L.divIcon({
    className: '',
    html: `<div class="ping"></div>`,
    iconSize: [20, 20]
  });

  const pingMarker = L.marker([lat, lng], { icon: div }).addTo(map);

  setTimeout(() => map.removeLayer(pingMarker), 2000);
}

// 미친 이펙트용 스타일 삽입
const pingStyle = document.createElement('style');
pingStyle.innerHTML = `
  .ping {
    width: 20px;
    height: 20px;
    border: 2px solid red;
    border-radius: 50%;
    animation: ping 1s ease-out infinite;
    transform: translate(-50%, -50%);
    position: relative;
    left: 10px;
    top: 10px;
  }

  @keyframes ping {
    0% { transform: scale(0.5); opacity: 1; }
    100% { transform: scale(2); opacity: 0; }
  }
`;
document.head.appendChild(pingStyle);