const CANVAS_WIDTH = 1050;
const CANVAS_HEIGHT = 600;

function baseTemplate(meta, pages) {
  return {
    id: meta.id,
    version: '1.0',
    preset: meta.id,
    title: meta.title,
    subtitle: meta.subtitle,
    shortDescription: meta.shortDescription,
    category: 'Business Cards',
    productLabel: 'Standard Visiting Cards',
    priceLabel: meta.priceLabel || '100 for ₹200.00',
    rating: 4.6,
    reviewCount: 1196,
    resultCount: 2860,
    themeOptions: meta.themeOptions || [],
    canvas: {
      width: CANVAS_WIDTH,
      height: CANVAS_HEIGHT,
      backgroundColor: '#FFFFFF',
      dpi: 300,
      print: {
        bleed: { value: 3, unit: 'mm' },
        safeMargin: { value: 3, unit: 'mm' },
        showCropMarks: true,
        showSafetyGuides: true,
        colorProfile: 'cmyk'
      }
    },
    assets: {
      images: [],
      fonts: []
    },
    pages
  };
}

function rect(id, left, top, width, height, fill, zIndex, paletteRole) {
  return {
    id,
    type: 'rect',
    visible: true,
    zIndex,
    editor: paletteRole ? { kind: 'shape', paletteRole } : undefined,
    properties: {
      left,
      top,
      width,
      height,
      fill,
      selectable: false,
      evented: false
    }
  };
}

function line(id, points, stroke, strokeWidth, zIndex, paletteRole) {
  return {
    id,
    type: 'line',
    visible: true,
    zIndex,
    editor: paletteRole ? { kind: 'shape', paletteRole } : undefined,
    properties: {
      points,
      stroke,
      strokeWidth,
      selectable: false,
      evented: false
    }
  };
}

function text(spec) {
  return {
    id: spec.id,
    type: 'textbox',
    visible: true,
    zIndex: spec.zIndex,
    editor: {
      kind: 'text',
      fieldId: spec.fieldId,
      label: spec.label,
      paletteRole: spec.paletteRole,
      pageName: spec.pageName
    },
    properties: {
      text: spec.value,
      left: spec.left,
      top: spec.top,
      width: spec.width,
      fontSize: spec.fontSize,
      fill: spec.fill,
      fontWeight: spec.fontWeight || 'normal',
      fontFamily: spec.fontFamily || 'Georgia',
      textAlign: spec.textAlign || 'left',
      editable: true
    }
  };
}

function placeholder(slot) {
  return [
    {
      id: `${slot.id}-box`,
      type: 'rect',
      visible: true,
      zIndex: slot.zIndex,
      editor: { kind: 'image-placeholder', slotId: slot.id },
      properties: {
        left: slot.left,
        top: slot.top,
        width: slot.width,
        height: slot.height,
        fill: '#D9D9D9',
        selectable: false,
        evented: false
      }
    },
    {
      id: `${slot.id}-label`,
      type: 'textbox',
      visible: true,
      zIndex: slot.zIndex + 1,
      editor: { kind: 'image-placeholder', slotId: slot.id },
      properties: {
        text: slot.text || 'Your Photo\nor\nLogo Here',
        left: slot.left + 8,
        top: slot.top + 22,
        width: slot.width - 16,
        fontSize: 20,
        fill: '#8C8C8C',
        fontFamily: 'Segoe UI',
        textAlign: 'center',
        selectable: false,
        evented: false
      }
    }
  ];
}

function imageSlot(id, side, label, left, top, width, height, frame = 'rect') {
  return { id, side, label, left, top, width, height, frame };
}

function createClassicBlue() {
  const themeOptions = [
    {
      id: 'sky',
      label: 'Sky',
      colors: ['#5D97D9', '#767676', '#62A98C', '#D83E51'],
      roles: { primary: '#5D97D9', secondary: '#767676', accent: '#5D97D9', accentSoft: '#DDEBFA' }
    },
    {
      id: 'teal',
      label: 'Teal',
      colors: ['#1D8C86', '#666666', '#3E5667', '#D35A5A'],
      roles: { primary: '#1D8C86', secondary: '#666666', accent: '#1D8C86', accentSoft: '#D8F1EE' }
    }
  ];

  const front = [
    rect('bg', 0, 0, 1050, 600, '#FFFFFF', 1),
    ...placeholder({ id: 'logoPhoto', left: 88, top: 118, width: 140, height: 140, zIndex: 3 }),
    text({ id: 'company', fieldId: 'companyName', label: 'Company Name', value: 'Company Name', left: 260, top: 132, width: 420, fontSize: 58, fill: '#5D97D9', fontWeight: 'bold', zIndex: 10, paletteRole: 'primary', pageName: 'front' }),
    text({ id: 'message', fieldId: 'companyMessage', label: 'Company Message', value: 'Company Message', left: 260, top: 203, width: 300, fontSize: 28, fill: '#767676', zIndex: 11, paletteRole: 'secondary', pageName: 'front' }),
    text({ id: 'name', fieldId: 'fullName', label: 'Full Name', value: 'Full Name', left: 736, top: 280, width: 220, fontSize: 47, fill: '#5D97D9', fontWeight: 'bold', textAlign: 'right', zIndex: 12, paletteRole: 'primary', pageName: 'front' }),
    text({ id: 'title', fieldId: 'jobTitle', label: 'Job Title', value: 'Job Title', left: 780, top: 338, width: 176, fontSize: 29, fill: '#767676', textAlign: 'right', zIndex: 13, paletteRole: 'secondary', pageName: 'front' }),
    text({ id: 'email', fieldId: 'emailOther', label: 'Email / Other', value: 'Email / Other', left: 710, top: 388, width: 246, fontSize: 26, fill: '#767676', textAlign: 'right', zIndex: 14, paletteRole: 'secondary', pageName: 'front' }),
    line('accent-soft', [88, 435, 960, 435], '#DDEBFA', 10, 15, 'accentSoft'),
    line('accent', [88, 435, 930, 435], '#5D97D9', 10, 16, 'accent'),
    text({ id: 'address1', fieldId: 'addressLine1', label: 'Address Line 1', value: 'Address Line 1', left: 88, top: 474, width: 260, fontSize: 27, fill: '#767676', zIndex: 17, paletteRole: 'secondary', pageName: 'front' }),
    text({ id: 'address2', fieldId: 'addressLine2', label: 'Address Line 2', value: 'Address Line 2', left: 88, top: 512, width: 260, fontSize: 27, fill: '#767676', zIndex: 18, paletteRole: 'secondary', pageName: 'front' }),
    text({ id: 'web', fieldId: 'webOther', label: 'Web / Other', value: 'Web / Other', left: 88, top: 550, width: 240, fontSize: 27, fill: '#767676', zIndex: 19, paletteRole: 'secondary', pageName: 'front' }),
    text({ id: 'phone', fieldId: 'phoneOther', label: 'Phone / Other', value: 'Phone / Other', left: 722, top: 550, width: 234, fontSize: 27, fill: '#767676', textAlign: 'right', zIndex: 20, paletteRole: 'secondary', pageName: 'front' })
  ];

  const back = [
    rect('back-bg', 0, 0, 1050, 600, '#EFF5FB', 1),
    rect('back-band', 0, 0, 1050, 110, '#5D97D9', 2, 'primary'),
    text({ id: 'backHeadline', fieldId: 'backHeadline', label: 'Back Headline', value: 'Make a memorable first impression.', left: 90, top: 160, width: 860, fontSize: 52, fill: '#344554', fontWeight: 'bold', zIndex: 3, pageName: 'back' }),
    text({ id: 'backBody', fieldId: 'backBody', label: 'Back Description', value: 'Add a QR code, offer, slogan, or appointment reminder on the reverse side.', left: 90, top: 265, width: 860, fontSize: 33, fill: '#576674', zIndex: 4, pageName: 'back' })
  ];

  return baseTemplate(
    {
      id: 'classic-blue',
      title: 'Clean corporate blue',
      subtitle: 'Modern serif layout with photo/logo block',
      shortDescription: 'A clean, spacious visiting-card template inspired by your reference screenshots.',
      themeOptions
    },
    [
      { name: 'front', metadata: { themeId: 'sky', imageSlots: [imageSlot('logoPhoto', 'front', 'Logo or photo', 88, 118, 140, 140)] }, layers: front },
      { name: 'back', metadata: { themeId: 'sky' }, layers: back }
    ]
  );
}

function createRegalDark() {
  const themeOptions = [
    {
      id: 'gold',
      label: 'Gold',
      colors: ['#D4B171', '#5C3A24', '#315947', '#153B63'],
      roles: { background: '#151515', primary: '#D4B171', secondary: '#B0925F', accent: '#8E6B35' }
    },
    {
      id: 'plum',
      label: 'Plum',
      colors: ['#E0C27E', '#6F2741', '#264D48', '#183C60'],
      roles: { background: '#171717', primary: '#E0C27E', secondary: '#B18B57', accent: '#6F2741' }
    }
  ];

    const front = [
      rect('bg', 0, 0, 1050, 600, '#151515', 1, 'background'),
      ...placeholder({ id: 'profilePhoto', left: 122, top: 170, width: 170, height: 170, zIndex: 2, text: 'Logo\nor\nPhoto' }),
      text({ id: 'full', fieldId: 'fullName', label: 'Full Name', value: 'FULL NAME', left: 0, top: 86, width: 1050, fontSize: 48, fill: '#D4B171', fontWeight: 'bold', textAlign: 'center', zIndex: 2, paletteRole: 'primary', pageName: 'front' }),
      text({ id: 'job', fieldId: 'jobTitle', label: 'Job Title', value: 'Job Title', left: 0, top: 152, width: 1050, fontSize: 30, fill: '#B0925F', textAlign: 'center', zIndex: 3, paletteRole: 'secondary', pageName: 'front' }),
    line('orn-left', [78, 264, 448, 264], '#8E6B35', 4, 4, 'accent'),
    line('orn-right', [602, 264, 972, 264], '#8E6B35', 4, 4, 'accent'),
    text({ id: 'mark', fieldId: 'companyMark', label: 'Center Mark', value: '◇', left: 463, top: 228, width: 124, fontSize: 56, fill: '#D4B171', textAlign: 'center', zIndex: 5, paletteRole: 'primary', pageName: 'front' }),
    text({ id: 'company', fieldId: 'companyName', label: 'Company Name', value: 'COMPANY NAME', left: 0, top: 302, width: 1050, fontSize: 42, fill: '#D4B171', fontWeight: 'bold', textAlign: 'center', zIndex: 6, paletteRole: 'primary', pageName: 'front' }),
    text({ id: 'phone', fieldId: 'phoneOther', label: 'Phone / Other', value: 'Phone / Other', left: 0, top: 406, width: 1050, fontSize: 28, fill: '#B0925F', textAlign: 'center', zIndex: 7, paletteRole: 'secondary', pageName: 'front' }),
    text({ id: 'address1', fieldId: 'addressLine1', label: 'Address Line 1', value: 'Address Line 1', left: 0, top: 458, width: 1050, fontSize: 24, fill: '#B0925F', textAlign: 'center', zIndex: 8, paletteRole: 'secondary', pageName: 'front' }),
    text({ id: 'address2', fieldId: 'addressLine2', label: 'Address Line 2', value: 'Address Line 2', left: 0, top: 493, width: 1050, fontSize: 24, fill: '#B0925F', textAlign: 'center', zIndex: 9, paletteRole: 'secondary', pageName: 'front' }),
    text({ id: 'web', fieldId: 'webOther', label: 'Web / Other', value: 'Web / Other', left: 0, top: 528, width: 1050, fontSize: 24, fill: '#B0925F', textAlign: 'center', zIndex: 10, paletteRole: 'secondary', pageName: 'front' })
  ];

  const back = [
    rect('back-bg', 0, 0, 1050, 600, '#151515', 1, 'background'),
    text({ id: 'backHeadline', fieldId: 'backHeadline', label: 'Back Headline', value: 'Elegant premium finish', left: 0, top: 150, width: 1050, fontSize: 54, fill: '#D4B171', fontWeight: 'bold', textAlign: 'center', zIndex: 2, paletteRole: 'primary', pageName: 'back' }),
    text({ id: 'backBody', fieldId: 'backBody', label: 'Back Description', value: 'Perfect for luxury salons, consultants, and boutique brands.', left: 135, top: 268, width: 780, fontSize: 31, fill: '#B0925F', textAlign: 'center', zIndex: 3, paletteRole: 'secondary', pageName: 'back' })
  ];

  return baseTemplate(
      {
        id: 'regal-dark',
        title: 'Luxury dark gold',
        subtitle: 'Premium centered layout for elegant brands',
        shortDescription: 'Dark premium card with gold typography and a centered formal composition.',
        themeOptions
      },
      [
      { name: 'front', metadata: { themeId: 'gold', imageSlots: [imageSlot('profilePhoto', 'front', 'Profile photo', 122, 170, 170, 170, 'rounded')] }, layers: front },
        { name: 'back', metadata: { themeId: 'gold' }, layers: back }
      ]
    );
  }

function createRibbonRed() {
  const themeOptions = [
    {
      id: 'red',
      label: 'Red',
      colors: ['#D22D2D', '#1269A8', '#48B7D8', '#B9CB27'],
      roles: { primary: '#D22D2D', secondary: '#666666', ribbon: '#D22D2D', sidePanel: '#D8DADF' }
    },
    {
      id: 'blue',
      label: 'Blue',
      colors: ['#2F73C4', '#8DA6C2', '#4BAFD0', '#C0C930'],
      roles: { primary: '#2F73C4', secondary: '#666666', ribbon: '#2F73C4', sidePanel: '#DEE3EA' }
    }
  ];

    const front = [
      rect('bg', 0, 0, 1050, 600, '#FFFFFF', 1),
      rect('side', 0, 0, 110, 600, '#D8DADF', 2, 'sidePanel'),
      ...placeholder({ id: 'ribbonPhoto', left: 716, top: 104, width: 150, height: 150, zIndex: 3, text: 'Photo' }),
      text({ id: 'name', fieldId: 'fullName', label: 'Full Name', value: 'Full Name', left: 146, top: 82, width: 320, fontSize: 47, fill: '#D22D2D', fontWeight: 'bold', zIndex: 3, paletteRole: 'primary', pageName: 'front' }),
    text({ id: 'job', fieldId: 'jobTitle', label: 'Job Title', value: 'Job Title', left: 146, top: 145, width: 220, fontSize: 28, fill: '#666666', zIndex: 4, paletteRole: 'secondary', pageName: 'front' }),
    text({ id: 'email', fieldId: 'emailOther', label: 'Email / Other', value: 'Email / Other', left: 146, top: 185, width: 245, fontSize: 26, fill: '#666666', zIndex: 5, paletteRole: 'secondary', pageName: 'front' }),
    rect('band', 78, 280, 972, 82, '#D22D2D', 6, 'ribbon'),
    text({ id: 'company', fieldId: 'companyName', label: 'Company Name', value: 'Company Name', left: 560, top: 295, width: 380, fontSize: 40, fill: '#FFFFFF', fontWeight: 'bold', textAlign: 'right', zIndex: 7, pageName: 'front' }),
    text({ id: 'message', fieldId: 'companyMessage', label: 'Company Message', value: 'Company Message', left: 655, top: 380, width: 285, fontSize: 25, fill: '#666666', textAlign: 'right', zIndex: 8, paletteRole: 'secondary', pageName: 'front' }),
    text({ id: 'address1', fieldId: 'addressLine1', label: 'Address Line 1', value: 'Address Line 1', left: 146, top: 445, width: 240, fontSize: 26, fill: '#666666', zIndex: 9, paletteRole: 'secondary', pageName: 'front' }),
    text({ id: 'address2', fieldId: 'addressLine2', label: 'Address Line 2', value: 'Address Line 2', left: 146, top: 482, width: 240, fontSize: 26, fill: '#666666', zIndex: 10, paletteRole: 'secondary', pageName: 'front' }),
    text({ id: 'web', fieldId: 'webOther', label: 'Web / Other', value: 'Web / Other', left: 146, top: 519, width: 240, fontSize: 26, fill: '#666666', zIndex: 11, paletteRole: 'secondary', pageName: 'front' }),
    text({ id: 'phone', fieldId: 'phoneOther', label: 'Phone / Other', value: 'Phone / Other', left: 720, top: 445, width: 220, fontSize: 26, fill: '#666666', textAlign: 'right', zIndex: 12, paletteRole: 'secondary', pageName: 'front' })
  ];

  const back = [
    rect('back-bg', 0, 0, 1050, 600, '#FFFFFF', 1),
    rect('back-band', 0, 504, 1050, 96, '#D22D2D', 2, 'ribbon'),
    text({ id: 'backHeadline', fieldId: 'backHeadline', label: 'Back Headline', value: 'Add offers, QR codes, or a service list', left: 120, top: 150, width: 810, fontSize: 48, fill: '#444444', fontWeight: 'bold', textAlign: 'center', zIndex: 3, pageName: 'back' }),
    text({ id: 'backFooter', fieldId: 'backFooter', label: 'Back Footer', value: 'This reverse side stays editable too.', left: 160, top: 275, width: 730, fontSize: 31, fill: '#666666', textAlign: 'center', zIndex: 4, pageName: 'back' })
  ];

  return baseTemplate(
      {
        id: 'ribbon-red',
      title: 'Ribbon spotlight red',
      subtitle: 'Bold horizontal brand bar with contact details',
      shortDescription: 'A striking ribbon layout for builders, retailers, and service businesses.',
      themeOptions
      },
      [
      { name: 'front', metadata: { themeId: 'red', imageSlots: [imageSlot('ribbonPhoto', 'front', 'Photo', 716, 104, 150, 150, 'rect')] }, layers: front },
        { name: 'back', metadata: { themeId: 'red' }, layers: back }
      ]
    );
  }

function createGeometricSlate() {
  const themeOptions = [
    {
      id: 'slate',
      label: 'Slate',
      colors: ['#566C88', '#C7B789', '#9BA6B8', '#D9E3F2'],
      roles: { primary: '#566C88', secondary: '#7B756B', shapeDark: '#566C88', shapeLight: '#C7B789', shapeMid: '#9BA6B8' }
    },
    {
      id: 'emerald',
      label: 'Emerald',
      colors: ['#2E706B', '#D1B474', '#ABC4C0', '#E8F1F0'],
      roles: { primary: '#2E706B', secondary: '#6E695E', shapeDark: '#2E706B', shapeLight: '#D1B474', shapeMid: '#ABC4C0' }
    }
  ];

  const front = [
    rect('bg', 0, 0, 1050, 600, '#FFFFFF', 1),
    ...placeholder({ id: 'geoPhoto', left: 118, top: 156, width: 190, height: 190, zIndex: 5, text: 'Photo' }),
      { id: 'shape-a', type: 'polygon', visible: true, zIndex: 2, editor: { kind: 'shape', paletteRole: 'shapeLight' }, properties: { left: 0, top: 0, points: [{ x: 0, y: 0 }, { x: 250, y: 0 }, { x: 145, y: 175 }, { x: 0, y: 175 }], fill: '#C7B789', selectable: false, evented: false } },
    { id: 'shape-b', type: 'polygon', visible: true, zIndex: 3, editor: { kind: 'shape', paletteRole: 'shapeMid' }, properties: { left: 0, top: 0, points: [{ x: 0, y: 130 }, { x: 260, y: 365 }, { x: 0, y: 600 }], fill: '#9BA6B8', opacity: 0.35, selectable: false, evented: false } },
    { id: 'shape-c', type: 'polygon', visible: true, zIndex: 4, editor: { kind: 'shape', paletteRole: 'shapeDark' }, properties: { left: 0, top: 0, points: [{ x: 100, y: 110 }, { x: 380, y: 355 }, { x: 100, y: 600 }], fill: '#566C88', opacity: 0.45, selectable: false, evented: false } },
    text({ id: 'company', fieldId: 'companyName', label: 'Company Name', value: 'COMPANY NAME', left: 590, top: 94, width: 310, fontSize: 34, fill: '#566C88', fontWeight: 'bold', textAlign: 'right', zIndex: 6, paletteRole: 'primary', pageName: 'front' }),
    text({ id: 'web', fieldId: 'webOther', label: 'Web / Other', value: 'Web / Other', left: 646, top: 140, width: 254, fontSize: 19, fill: '#7B756B', textAlign: 'right', zIndex: 7, paletteRole: 'secondary', pageName: 'front' }),
    text({ id: 'fullName', fieldId: 'fullName', label: 'Full Name', value: 'FULL NAME', left: 582, top: 235, width: 318, fontSize: 36, fill: '#566C88', fontWeight: 'bold', textAlign: 'right', zIndex: 8, paletteRole: 'primary', pageName: 'front' }),
    text({ id: 'jobTitle', fieldId: 'jobTitle', label: 'Job Title', value: 'Job Title', left: 654, top: 286, width: 246, fontSize: 24, fill: '#7B756B', textAlign: 'right', zIndex: 9, paletteRole: 'secondary', pageName: 'front' }),
    text({ id: 'address1', fieldId: 'addressLine1', label: 'Address Line 1', value: 'Address Line 1', left: 634, top: 398, width: 266, fontSize: 21, fill: '#7B756B', textAlign: 'right', zIndex: 10, paletteRole: 'secondary', pageName: 'front' }),
    text({ id: 'address2', fieldId: 'addressLine2', label: 'Address Line 2', value: 'Address Line 2', left: 634, top: 432, width: 266, fontSize: 21, fill: '#7B756B', textAlign: 'right', zIndex: 11, paletteRole: 'secondary', pageName: 'front' }),
    text({ id: 'email', fieldId: 'emailOther', label: 'Email / Other', value: 'Email / Other', left: 612, top: 466, width: 288, fontSize: 21, fill: '#7B756B', textAlign: 'right', zIndex: 12, paletteRole: 'secondary', pageName: 'front' }),
    text({ id: 'phone', fieldId: 'phoneOther', label: 'Phone / Other', value: 'Phone / Other', left: 612, top: 500, width: 288, fontSize: 21, fill: '#7B756B', textAlign: 'right', zIndex: 13, paletteRole: 'secondary', pageName: 'front' })
  ];

  const back = [
    rect('back-bg', 0, 0, 1050, 600, '#F7F8FA', 1),
    text({ id: 'backHeadline', fieldId: 'backHeadline', label: 'Back Headline', value: 'Architectural, editorial, and brand-ready', left: 140, top: 170, width: 770, fontSize: 50, fill: '#566C88', fontWeight: 'bold', textAlign: 'center', zIndex: 2, paletteRole: 'primary', pageName: 'back' }),
    text({ id: 'backBody', fieldId: 'backBody', label: 'Back Description', value: 'Use the reverse side for services, social handles, coupons, or directions.', left: 150, top: 275, width: 750, fontSize: 30, fill: '#6B675E', textAlign: 'center', zIndex: 3, pageName: 'back' })
  ];

  return baseTemplate(
      {
        id: 'geometric-slate',
      title: 'Geometric slate',
      subtitle: 'Editorial shapes with modern right-aligned details',
      shortDescription: 'A structured layout for architects, agencies, and high-design studios.',
      themeOptions
      },
      [
      { name: 'front', metadata: { themeId: 'slate', imageSlots: [imageSlot('geoPhoto', 'front', 'Photo', 118, 156, 190, 190, 'rounded')] }, layers: front },
        { name: 'back', metadata: { themeId: 'slate' }, layers: back }
      ]
    );
  }

function createAppointmentCard() {
  const themeOptions = [
    {
      id: 'clinic',
      label: 'Clinic',
      colors: ['#566A77', '#19A8E0', '#FFFFFF', '#D8EEF7'],
      roles: { background: '#566A77', primary: '#FFFFFF', accent: '#19A8E0' }
    }
  ];

    const front = [
      rect('bg', 0, 0, 1050, 600, '#FFFFFF', 1),
      ...placeholder({ id: 'clinicLogo', left: 120, top: 160, width: 150, height: 150, zIndex: 2, text: 'Logo' }),
      text({ id: 'company', fieldId: 'companyName', label: 'Company Name', value: 'Healthy Smiles Clinic', left: 140, top: 170, width: 770, fontSize: 56, fill: '#566A77', fontWeight: 'bold', textAlign: 'center', zIndex: 2, pageName: 'front' }),
    text({ id: 'message', fieldId: 'companyMessage', label: 'Company Message', value: 'Dental care, checkups, whitening, and family appointments', left: 160, top: 270, width: 730, fontSize: 30, fill: '#566A77', textAlign: 'center', zIndex: 3, pageName: 'front' })
  ];

  const back = [
    rect('bg-back', 0, 0, 1050, 600, '#566A77', 1, 'background'),
    text({ id: 'head', fieldId: 'backHeadline', label: 'Back Headline', value: 'Your Next Appointment', left: 230, top: 50, width: 590, fontSize: 45, fill: '#FFFFFF', fontWeight: 'bold', textAlign: 'center', zIndex: 2, paletteRole: 'primary', pageName: 'back' }),
    rect('band', 0, 525, 1050, 75, '#19A8E0', 3, 'accent')
  ];

  return baseTemplate(
      {
        id: 'appointment-card',
      title: 'Appointment reminder back',
      subtitle: 'Service card with editable reverse-side layout',
      shortDescription: 'A service-business card inspired by the appointment reminder screenshot.',
      priceLabel: '100 for ₹290.00',
      themeOptions
      },
      [
      { name: 'front', metadata: { themeId: 'clinic', imageSlots: [imageSlot('clinicLogo', 'front', 'Logo', 120, 160, 150, 150, 'circle')] }, layers: front },
        { name: 'back', metadata: { themeId: 'clinic' }, layers: back }
      ]
    );
  }

function createWeddingRound() {
  const themeOptions = [
    {
      id: 'rose',
      label: 'Rose',
      colors: ['#b8617a', '#e9c6cf', '#f7f0f2', '#6c4453'],
      roles: {
        background: '#f7f0f2',
        primary: '#b8617a',
        secondary: '#6c4453',
        accent: '#e9c6cf'
      }
    },
    {
      id: 'sage',
      label: 'Sage',
      colors: ['#708c7d', '#dfe8e1', '#f8faf8', '#516358'],
      roles: {
        background: '#f8faf8',
        primary: '#708c7d',
        secondary: '#516358',
        accent: '#dfe8e1'
      }
    }
  ];

  const front = [
    rect('bg', 0, 0, 1050, 600, '#f7f0f2', 1, 'background'),
    rect('band-top', 0, 0, 1050, 78, '#e9c6cf', 2, 'accent'),
    rect('band-bottom', 0, 522, 1050, 78, '#e9c6cf', 2, 'accent'),
    ...placeholder({ id: 'couplePhoto', left: 118, top: 150, width: 220, height: 220, zIndex: 3, text: 'Couple\nPhoto' }),
    text({ id: 'headline', fieldId: 'companyName', label: 'Wedding Title', value: 'Aarav weds Meera', left: 396, top: 152, width: 520, fontSize: 54, fill: '#b8617a', fontWeight: 'bold', zIndex: 10, paletteRole: 'primary', pageName: 'front' }),
    text({ id: 'subhead', fieldId: 'companyMessage', label: 'Ceremony Line', value: 'Together with their families invite you to celebrate', left: 396, top: 232, width: 500, fontSize: 28, fill: '#6c4453', zIndex: 11, paletteRole: 'secondary', pageName: 'front' }),
    text({ id: 'date', fieldId: 'fullName', label: 'Date', value: '12 December 2026', left: 396, top: 316, width: 500, fontSize: 34, fill: '#6c4453', zIndex: 12, paletteRole: 'secondary', pageName: 'front' }),
    text({ id: 'venue', fieldId: 'addressLine1', label: 'Venue', value: 'Royal Garden Palace, Jaipur', left: 396, top: 366, width: 500, fontSize: 30, fill: '#6c4453', zIndex: 13, paletteRole: 'secondary', pageName: 'front' })
  ];

  const back = [
    rect('bg-back', 0, 0, 1050, 600, '#f7f0f2', 1, 'background'),
    text({ id: 'backHeadline', fieldId: 'backHeadline', label: 'Back Headline', value: 'Wedding Program', left: 0, top: 86, width: 1050, fontSize: 52, fill: '#b8617a', fontWeight: 'bold', textAlign: 'center', zIndex: 2, paletteRole: 'primary', pageName: 'back' }),
    text({ id: 'backBody', fieldId: 'backBody', label: 'Schedule', value: 'Mehendi 5 PM\nBaraat 7 PM\nDinner 8 PM\nReception 9 PM', left: 260, top: 180, width: 530, fontSize: 32, fill: '#6c4453', textAlign: 'center', zIndex: 3, paletteRole: 'secondary', pageName: 'back' }),
    text({ id: 'footer', fieldId: 'backFooter', label: 'Footer', value: 'With blessings from all our loved ones', left: 180, top: 468, width: 690, fontSize: 26, fill: '#6c4453', textAlign: 'center', zIndex: 4, paletteRole: 'secondary', pageName: 'back' })
  ];

  return baseTemplate(
    {
      id: 'wedding-round',
      title: 'Wedding round floral',
      subtitle: 'Elegant wedding card with circular photo frame',
      shortDescription: 'Soft wedding invitation style with a round image frame and formal typography.',
      priceLabel: '100 for INR 390.00',
      themeOptions
    },
    [
      { name: 'front', metadata: { themeId: 'rose', imageSlots: [imageSlot('couplePhoto', 'front', 'Couple photo', 118, 150, 220, 220, 'circle')] }, layers: front },
      { name: 'back', metadata: { themeId: 'rose' }, layers: back }
    ]
  );
}

function cloneTemplate(template) {
  return JSON.parse(JSON.stringify(template));
}

function basePresetFactories() {
  return {
    'classic-blue': createClassicBlue,
    'regal-dark': createRegalDark,
    'ribbon-red': createRibbonRed,
    'geometric-slate': createGeometricSlate,
    'appointment-card': createAppointmentCard,
    'wedding-round': createWeddingRound
  };
}

const presetVariantBlueprints = [
  { suffix: 'minimal-ivory', label: 'Minimal Ivory', dy: -10, fontScale: 0.96, themeOffset: 0, priceLabel: '100 for INR 220.00' },
  { suffix: 'modern-ink', label: 'Modern Ink', dy: 6, fontScale: 0.94, themeOffset: 1, priceLabel: '100 for INR 240.00' },
  { suffix: 'clean-grid', label: 'Clean Grid', dy: 12, fontScale: 0.92, themeOffset: 0, priceLabel: '100 for INR 210.00' },
  { suffix: 'executive-plus', label: 'Executive Plus', dy: -4, fontScale: 1.02, themeOffset: 1, priceLabel: '100 for INR 260.00' },
  { suffix: 'portrait-frame', label: 'Portrait Frame', dy: 8, fontScale: 0.95, themeOffset: 0, slotFrame: 'rounded', priceLabel: '100 for INR 250.00' },
  { suffix: 'circle-frame', label: 'Circle Frame', dy: 0, fontScale: 0.93, themeOffset: 1, slotFrame: 'circle', priceLabel: '100 for INR 255.00' },
  { suffix: 'square-frame', label: 'Square Frame', dy: 14, fontScale: 0.91, themeOffset: 0, slotFrame: 'rect', priceLabel: '100 for INR 230.00' },
  { suffix: 'soft-premium', label: 'Soft Premium', dy: -16, fontScale: 0.97, themeOffset: 1, priceLabel: '100 for INR 270.00' },
  { suffix: 'studio-edit', label: 'Studio Edit', dy: 10, fontScale: 0.9, themeOffset: 0, priceLabel: '100 for INR 280.00' }
];

function createVariantTemplate(baseId, blueprint, index) {
  const template = cloneTemplate(basePresetFactories()[baseId]());
  template.id = `${baseId}-${blueprint.suffix}`;
  template.preset = template.id;
  template.title = `${template.title} ${blueprint.label}`;
  template.subtitle = `${template.subtitle} with tuned spacing for editor-based customization`;
  template.shortDescription = `${template.shortDescription} Variant ${index + 1} with safer text spacing and editor-friendly image placement.`;
  template.priceLabel = blueprint.priceLabel || template.priceLabel;

  (template.pages || []).forEach((page, pageIndex) => {
    (page.layers || []).forEach((layer) => {
      if (layer.editor && layer.editor.kind === 'text') {
        layer.properties.top = Number(layer.properties.top || 0) + blueprint.dy + pageIndex * 2;
        layer.properties.fontSize = Math.max(18, Math.round(Number(layer.properties.fontSize || 24) * blueprint.fontScale));
        if (layer.properties.width) {
          layer.properties.width = Math.max(180, Math.round(layer.properties.width + 20));
        }
      }
    });

    const slots = (((page.metadata || {}).imageSlots) || []).slice();
    slots.forEach((slot) => {
      if (blueprint.slotFrame) {
        slot.frame = blueprint.slotFrame;
      }
    });
  });

  const themeOptions = template.themeOptions || [];
  if (themeOptions.length) {
    const themeId = themeOptions[(index + blueprint.themeOffset) % themeOptions.length].id;
    return applyThemeToTemplate(template, themeId);
  }

  return template;
}

function presetFactories() {
  const factories = { ...basePresetFactories() };
  Object.keys(basePresetFactories()).forEach((baseId) => {
    presetVariantBlueprints.forEach((blueprint, index) => {
      const presetId = `${baseId}-${blueprint.suffix}`;
      factories[presetId] = () => createVariantTemplate(baseId, blueprint, index);
    });
  });
  return factories;
}

function createTemplateFromPreset(id) {
  const factory = presetFactories()[id];
  if (!factory) {
    throw new Error(`Unknown preset "${id}"`);
  }

  return factory();
}

function listPresetSummaries() {
  return Object.keys(presetFactories()).map((id) => {
    const template = createTemplateFromPreset(id);
    return {
      id,
      title: template.title,
      subtitle: template.subtitle,
      colors: template.themeOptions[0].colors
    };
  });
}

function applyThemeToTemplate(template, themeId) {
  const theme = (template.themeOptions || []).find((item) => item.id === themeId);
  if (!theme) {
    return template;
  }

  const themed = JSON.parse(JSON.stringify(template));
  for (const page of themed.pages || []) {
    page.metadata = page.metadata || {};
    page.metadata.themeId = themeId;
    for (const layer of page.layers || []) {
      const role = layer.editor && layer.editor.paletteRole;
      if (!role || !theme.roles[role]) {
        continue;
      }
      if (layer.type === 'line') {
        layer.properties.stroke = theme.roles[role];
      } else {
        layer.properties.fill = theme.roles[role];
      }
    }
  }

  return themed;
}

module.exports = {
  CANVAS_WIDTH,
  CANVAS_HEIGHT,
  createTemplateFromPreset,
  listPresetSummaries,
  applyThemeToTemplate
};
