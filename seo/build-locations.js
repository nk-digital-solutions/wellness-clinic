// Builds the location page data for the plugin and the treatment-by-town keyword sheet.
// Run from the repository root: node seo/build-locations.js
const fs = require('fs');
const content = require('../wellness-clinic-theme/data/content.json');
const seo = require('../wellness-clinic-theme/data/seo.json');

// slug start: [name, keyword, one line]
const treatments = {
	'private-gp': ['Private GP', 'private GP', 'GP appointments without NHS registration.'],
	'blood-tests': ['Blood tests', 'private blood test', 'Private blood testing with no GP referral needed.'],
	'alliance-scans': ['Alliance Scans', 'private scan', 'Private scans at the clinic.'],
	'circumcision': ['Circumcision', 'circumcision clinic', 'Circumcision following a consultation.'],
	'diabetes-clinic': ['Diabetes clinic', 'private diabetes clinic', 'Diabetes checks, advice and support.'],
	'ear-wax-removal': ['Ear wax removal', 'ear wax removal', 'Ear wax removal by trained clinicians.'],
	'medical-examinations': ['Medical examinations', 'private medical', 'Medical examinations for work and other purposes.'],
	'minor-surgery': ['Minor surgery', 'private minor surgery', 'Minor procedures following a consultation.'],
	'podiatry': ['Podiatry', 'podiatrist', 'Foot assessment and care.'],
	'taxi-medicals': ['Taxi medicals', 'taxi medical', 'Medicals for taxi drivers.'],
	'vitamin-clinic': ['Vitamin clinic', 'vitamin deficiency blood test', 'Consultation and blood testing for deficiencies.'],
	'massage-therapy': ['Massage therapy', 'massage therapy', 'Deep tissue, sports, holistic and head massage.'],
	'pendle-therapy': ['Pendle Therapy Services', 'sports massage', 'Sports massage for recovery and tension.'],
	'home-visit-massage': ['Home visit massage', 'home visit massage', 'Ask us whether we can visit your address.'],
	'cupping': ['Cupping', 'cupping therapy', 'Wet and dry cupping.'],
	'facials': ['Facials', 'facial', 'Facial treatments.'],
	'beyouthful': ['BeYouthful Therapies', 'aesthetic clinic', 'Aesthetic treatments following a consultation.'],
	'express-treatments': ['Express treatments', 'express massage', 'Shorter appointments for busy days.'],
	'wellness-course': ['Courses of treatment', 'wellness treatment course', 'Planned courses of wellbeing treatments.'],
};
const list = Object.entries(treatments).map(([key, [name, keyword, line]]) => {
	const slug = Object.keys(content).find((s) => s.startsWith(key));
	if (!slug) throw new Error('no page for ' + key);
	const medical = content[slug].path.startsWith('medical');
	return { key, name, keyword, line, path: content[slug].path, medical };
});

// Region names from the clinic's list get a page too.
const extra = { 'East Lancashire and Rossendale': 'East Lancashire', 'Fylde Coast': 'Fylde Coast', 'North Lancashire': 'North Lancashire' };
const groups = seo.areas.map((g) => ({
	name: g.name,
	towns: [...new Set([...(extra[g.name] ? [extra[g.name]] : []), ...g.towns])],
}));

fs.writeFileSync('seo/wac-yoast-seo/locations.json', JSON.stringify({ groups, treatments: list }, null, 1));

const townPages = require('./wac-yoast-seo/towns.json');
// The theme keeps its own copy to draw the town pages.
fs.writeFileSync('wellness-clinic-theme/data/towns.json', JSON.stringify({ treatments: list, towns: townPages }, null, 1));
const towns = townPages.map((t) => t.town);
const q = (v) => '"' + String(v).replace(/"/g, '""') + '"';
const rows = [['Priority', 'Area', 'Town', 'Treatment', 'Keyword', 'Keyword (near)', 'Location page', 'Treatment page']];
groups.forEach((g, i) => g.towns.forEach((town) => list.forEach((t) => {
	const slug = town.toLowerCase().replace(/[^a-z0-9]+/g, '-');
	rows.push([i + 1, g.name, town, t.name, `${t.keyword} ${town}`, `${t.keyword} near ${town}`,
		`https://wellnessattheclinic.com/areas-we-cover/${towns.includes(town) ? slug + '/' : ''}`, `https://wellnessattheclinic.com/${t.path}/`]);
})));
fs.writeFileSync('seo/location-keywords.csv', '﻿' + rows.map((r) => r.map(q).join(',')).join('\r\n') + '\r\n');
console.log(groups.map((g) => g.name + ': ' + g.towns.length).join('\n'));
console.log('towns', groups.reduce((n, g) => n + g.towns.length, 0), 'keyword rows', rows.length - 1);
