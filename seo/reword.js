// Rewords "Nelson & Pendle" copy to cover the wider area.
// Writes the old and new sentences to the theme (data/wording.json) and updates data/content.json.
// Run once from the repo root: node seo/reword.js
const fs = require('fs');
const file = 'wellness-clinic-theme/data/content.json';
const source = fs.readFileSync(file, 'utf8');
const content = JSON.parse(source);

const exact = [
	[/^As a local wellness clinic in .*community\.$/, 'As a wellness clinic in Nelson, we’re proud to welcome patients from Pendle, Burnley, the Ribble Valley and across Lancashire.'],
	[/^Our brand new clinic is located in Lancashire.*access\.$/, '$& Patients are welcome from Pendle, Burnley, the Ribble Valley and across Lancashire.'],
	[/proud to serve the Nelson & Pendle community/, 'proud to welcome patients from across Lancashire'],
	[/^We’re proud to be a trusted provider of Blood Tests.*$/, 'We provide blood tests at our Nelson clinic for patients from across Lancashire, with reliable, compassionate care.'],
	[/^Expert Care for Nelson & Pendle Patients$/, 'Expert Care for Patients Across Lancashire'],
	[/^Wellness clinic Nelson & Pendle is a multidisciplinary centre/, 'Our Nelson clinic is a multidisciplinary centre for patients from across Lancashire,'],
	[/Therapies at Wellness clinic Nelson & Pendle/, 'Therapies at our Nelson clinic'],
	[/our Nelson & Pendle wellness clinic/, 'our Nelson wellness clinic'],
	[/(Wellness (@|at) [Tt]he Clinic|At BeYouthful Therapies) Nelson & Pendle/, '$1'],
	[/sessions in Nelson & Pendle sessions/, 'sessions'],
	[/^Our (Facials) Nelson & Pendle treatments/, 'Our facial treatments'],
	[/^Our (Cupping|Podiatry|massage therapy) Nelson & Pendle (services?)/, (m, name, noun) => `Our ${name.toLowerCase()} ${noun}`],
];

function reword(text) {
	for (const [find, replace] of exact) {
		if (find.test(text)) return text.replace(find, replace);
	}
	return text
		.replace(/in Nelson & Pendle/g, 'in Nelson & East Lancashire')
		.replace(/Nelson & Pendle/g, 'in Nelson & East Lancashire');
}

const pairs = new Map();
(function walk(value, key, page) {
	if (typeof value === 'string') {
		if (/path|slug|match|image|url/i.test(key)) return;
		for (const part of value.split(/(?<=[.!?])\s+(?=[A-Z<])|<\/?(?:p|h\d|li|ul|strong|em|a|br)\b[^>]*>|\n/)) {
			const text = part.trim();
			if (!/Nelson & Pendle/.test(text)) continue;
			// Home visits: the area the clinic travels to is not being widened.
			const homeVisit = page.startsWith('home-visit') || /home visit/i.test(text);
			pairs.set(text, homeVisit ? text : reword(text));
		}
	} else if (value && typeof value === 'object') {
		for (const [k, v] of Object.entries(value)) walk(v, k, page || k);
	}
})(content, '', '');

// Page by page, so home visit wording is left alone.
for (const [slug, page] of Object.entries(content)) {
	if (!slug.startsWith('home-visit') && !/privacy|terms/.test(slug)) {
		(function walk(value, key) {
			for (const [k, v] of Object.entries(value)) {
				if (typeof v === 'string' && !/path|slug|match|image|url/i.test(k)) {
					value[k] = [...pairs].sort((a, b) => b[0].length - a[0].length).reduce((s, [a, b]) => (a === b ? s : s.split(a).join(b)), v);
				} else if (v && typeof v === 'object') walk(v, k);
			}
		})(page, slug);
	}
}

fs.writeFileSync('wellness-clinic-theme/data/wording.json', JSON.stringify(Object.fromEntries(pairs), null, 1));
const indent = (source.match(/\n([ \t]+)/) || [, ' '])[1];
fs.writeFileSync(file, JSON.stringify(content, null, indent) + (source.endsWith('\n') ? '\n' : ''));
console.log([...pairs].map(([a, b]) => (a === b ? 'KEEP ' : '') + b).join('\n'));
