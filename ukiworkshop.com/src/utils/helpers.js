import moment from 'moment';

export function random(min, max) {
  return Math.floor(Math.random() * (max - min + 1) + min)
}

/**
 * Randomize array element order in-place.
 * Using Durstenfeld shuffle algorithm.
 */
export const shuffleArray = (array) => {
  for (let i = array.length - 1; i > 0; i--) {
    let j = Math.floor(Math.random() * (i + 1))
    let temp = array[i]
    array[i] = array[j]
    array[j] = temp
  }
  return array
}

// export const getUrlOfFile = (file, default_image = 'avatars/default.jpeg') => {
//   try {
//     return URL.createObjectURL(file);
//   } catch (error) {
//     return file || './img/' + default_image;
//   }
// }

export const getUrlOfFile = (file, default_image = 'avatars/default.jpeg') => {
  // Ambil base URL dari .env frontend, hapus /api/v1 di belakang
  let baseUrl = process.env.VUE_APP_API;
  baseUrl = baseUrl.replace(/\/api\/v1$/, ''); // hapus /api/v1 di belakang

  if (file && typeof file === 'object') {
    try {
      return URL.createObjectURL(file);
    } catch (error) {
      return './img/' + default_image;
    }
  }
  if (typeof file === 'string' && /^https?:\/\//.test(file)) {
    return file;
  }
  if (typeof file === 'string' && file !== '') {
    return baseUrl + '/storage/' + file;
  }
  return './img/' + default_image;
}


export const getClassStatus = (status) => {
  let result = 'success';
  switch (status) {
    case "pending":
      result = "warning";
    break;
    case "on_progress":
      result = "info";
    break;
    case "checking_karu":
      result = "purple";
    break;
    case "checking_sa":
      result = "dark-green";
    break;
    case "active":
    case "close":
      result = "success";
      break;
    case "cancel":
    case "inactive":
      result = "danger";
    break;
  }
  return result;
}

export const str_slug = (string) => {
  var slug = "";
  // Change to lower case
  var titleLower = string.toLowerCase();
  // Letter "e"
  slug = titleLower.replace(/e|é|è|ẽ|ẻ|ẹ|ê|ế|ề|ễ|ể|ệ/gi, 'e');
  // Letter "a"
  slug = slug.replace(/a|á|à|ã|ả|ạ|ă|ắ|ằ|ẵ|ẳ|ặ|â|ấ|ầ|ẫ|ẩ|ậ/gi, 'a');
  // Letter "o"
  slug = slug.replace(/o|ó|ò|õ|ỏ|ọ|ô|ố|ồ|ỗ|ổ|ộ|ơ|ớ|ờ|ỡ|ở|ợ/gi, 'o');
  // Letter "u"
  slug = slug.replace(/u|ú|ù|ũ|ủ|ụ|ư|ứ|ừ|ữ|ử|ự/gi, 'u');
  // Letter "d"
  slug = slug.replace(/đ/gi, 'd');
  // Trim the last whitespace
  slug = slug.replace(/\s*$/g, '');
  // Change whitespace to "-"
  slug = slug.replace(/\s+/g, '-');

  return slug;
}

export const get_ext_url = (url) => {
  const pieces = url.split(".");
  return pieces[pieces.length - 1];
}

export const is_image = (file) => {
  return file['type'].split('/')[0] === "image";
}

export const is_image_url = (url) => {
  const pieces = url.split(".");
  const ext = pieces[pieces.length - 1];
  return ext === 'jpg' || ext === 'jpeg' || ext === 'png' || ext === 'svg' || ext === 'ico';
}

export const getFileName = (file) => {
  let segment = file.split("/");
  return segment[segment.length - 1];
}

export const reformattedDate = (date) => {
  return moment(date).format("DD-MM-YYYY");
}

export const sellPriceFormat = (hpp) => {
  let persen = 0;
  switch (true) {
    case hpp >= 0 && hpp < 11000:
      persen = 1.0; // 100%
      break;
    case hpp >= 11000 && hpp < 21000:
      persen = 0.75; // 75%
      break;
    case hpp >= 21000 && hpp < 31000:
      persen = 0.6; // 60%
      break;
    case hpp >= 31000 && hpp < 41000:
      persen = 0.5; // 50%
      break;
    case hpp >= 41000 && hpp < 71000:
      persen = 0.4; // 40%
      break;
    case hpp >= 71000 && hpp < 81000:
      persen = 0.35; // 35%
      break;
    case hpp >= 81000 && hpp < 101000:
      persen = 0.3; // 30%
      break;
    case hpp >= 101000 && hpp < 151000:
      persen = 0.25; // 25%
      break;
    case hpp >= 151000 && hpp < 801000:
      persen = 0.2; // 20%
      break;
    case hpp >= 801000:
      persen = 0.15; // 15%
      break;
    default:
      persen = 0;
      break;
  }

  return persen;
}

export function calculateBaseFare(flatRate, visitBy) {
  const percentageMap = {
    motorcycle: 0.2141,
    car: 0.2497,
    towing: 0.5708,
  };

  const percentage = percentageMap[visitBy];

  if (!percentage) {
    throw new Error(`Unknown visitBy type: ${visitBy}`);
  }

  return flatRate * percentage;
}

export const formattedNumber = (val) => {
  if (val.toString().includes('.')) {
      return parseFloat(val).toFixed(2); // Format angka dengan 2 desimal
  } else {
      return val; // Kembalikan nilai asli jika tidak ada desimal
  }
}

export function calculateOplPrice(requestAmount) {
  let percent = 0.5;
  if (requestAmount > 100000 && requestAmount <= 500000) {
    percent = 0.3;
  } else if (requestAmount > 500000 && requestAmount <= 1000000) {
    percent = 0.2;
  } else if (requestAmount > 1000000) {
    percent = 0.15;
  }
  return Math.round(requestAmount + (requestAmount * percent));
}