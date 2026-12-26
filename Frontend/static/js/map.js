const styleArray = [{
    "featureType": "water",
    "stylers": [{
        "color": "#ffffff"
    }]
}, {
    "featureType": "landscape.natural.landcover",
    "stylers": [{
        "color": "#c0c0c0"
    }]
}, {
    "featureType": "landscape.natural.terrain",
    "stylers": [{
        "color": "#c0c0c0"
    }]
}, {
    "featureType": "administrative",
    "elementType": "labels.text",
    "stylers": [{
            "color": "#c0c0c0"
        },
        {
            "visibility": "off"
        }
    ]
}, {
    "elementType": "labels.icon",
    "stylers": [{
        "visibility": "off"
    }]
}, {
    "featureType": "landscape.natural.terrain",
    "stylers": [{
        "color": "#c0c0c0"
    }]
}, {
    "featureType": "landscape",
    "stylers": [{
        "color": "#c0c0c0"
    }]
}, {
    "featureType": "poi",
    "stylers": [{
        "color": "#c0c0c0"
    }]
}, {
    "featureType": "road",
    "stylers": [{
        "visibility": "off"
    }]
}, {
    "featureType": "administrative",
    "stylers": [{
        "color": "#ffffff"
    }]
}, {
    "featureType": "water",
    "elementType": "labels.text",
    "stylers": [{
        "visibility": "off"
    }]
}, {
    "featureType": "landscape",
    "elementType": "labels.text",
    "stylers": [{
        "visibility": "off"
    }]
}, {
    "elementType": "labels.text",
    "stylers": [{
        "visibility": "off"
    }]
}, {
    "featureType": "administrative.country",
    "elementType": "labels.text.stroke",
    "stylers": [{
            "visibility": "on"
        },
        {
            "color": "#777777"
        }
    ]
}, {
    "featureType": "administrative.province",
    "elementType": "labels.text.stroke",
    "stylers": [{
            "visibility": "on"
        },
        {
            "color": "#777777"
        }
    ]
}, {
    "featureType": "administrative.locality",
    "elementType": "labels",
    "stylers": [{
            "color": "#777777"
        },
        {
            "visibility": "simplified"
        }
    ]
}, {
    "featureType": "transit.line",
    "stylers": [{
        "visibility": "off"
    }]
}];

export function initMap() {
  const container = document.getElementById('map-overview');
  const map = new google.maps.Map(container, {
    center: { lat: 3.513421045640057, lng: 116.71875 },
    styles: styleArray,
    zoom: 4,
    minZoom: 3,
    mapTypeControl: false
  });
  const popup = new google.maps.InfoWindow({ maxWidth: 270 });
  const pinSize = 32;
  const pins = JSON.parse(document.getElementById('container-map-posts').dataset.pins);
  let openLatest;
  for (const pin of pins) {
    const lat = Number.parseFloat(pin.lat);
    const lng = Number.parseFloat(pin.lng);
    if (!Number.isFinite(lat) || !Number.isFinite(lng) || !pin.url) continue;
    const marker = new google.maps.Marker({
      map, position: { lat, lng }, title: pin.title,
      icon: { url: '/Frontend/img/location-pin.png', scaledSize: new google.maps.Size(pinSize, pinSize) }
    });
    const open = (initial = false) => {
      const link = document.createElement('a');
      link.className = 'infobubble';
      link.href = pin.url;
      const image = document.createElement('img');
      image.src = pin.img;
      image.alt = '';
      const title = document.createElement('h2');
      title.textContent = pin.title;
      const date = document.createElement('p');
      date.textContent = pin.date;
      link.append(image, title, date);
      popup.setOptions({ disableAutoPan: initial });
      if (initial) {
        map.setCenter({ lat, lng });
        // The popup sits above its pin. Center the rendered card just once.
        const centerPopup = () => {
          if (!link.isConnected) return;
          const card = link.closest('.gm-style-iw-c') || link;
          const pointer = container.querySelector('.gm-style-iw-tc');
          map.panBy(0, -Math.round(pinSize + (pointer?.offsetHeight || 0) + card.offsetHeight / 2));
        };
        // Let Maps apply its height limit on short screens before measuring.
        google.maps.event.addListenerOnce(popup, 'visible', () => requestAnimationFrame(centerPopup));
      }
      popup.setContent(link);
      popup.open({ map, anchor: marker, shouldFocus: false });
    };
    marker.addListener('click', () => open());
    openLatest = () => open(true);
  }
  openLatest?.();
}

