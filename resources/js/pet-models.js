import * as THREE from 'three';

const actionDurations = {
    feed: 30_000,
    clean: 30_000,
    play: 60_000,
    rest: 90_000,
    hatch: 6_200,
};

const dogLooks = {
    maltese: { fur: 0xfaf8f2, chest: 0xffffff, ears: 'floppy', length: 1, legs: 0.62, tail: 'curl', bow: 0xb9a6f0, fluffy: true },
    corgi: { fur: 0xd98943, chest: 0xfff3e0, ears: 'pointed', length: 1.12, legs: 0.38, tail: 'stub', cheeks: 0xfff3e0 },
    husky: { fur: 0x6a7080, chest: 0xffffff, ears: 'pointed', length: 1, legs: 0.56, tail: 'curl', cheeks: 0xffffff, eyes: 0x72c6f4, mask: true },
    golden: { fur: 0xe7ad53, chest: 0xf2d08f, ears: 'floppy', length: 1.12, legs: 0.58, tail: 'long', cheeks: 0xf2d08f },
    samoyed: { fur: 0xfafaff, chest: 0xffffff, ears: 'pointed', length: 1, legs: 0.68, tail: 'curl', fluffy: true },
    pomeranian: { fur: 0xf0a04b, chest: 0xf8ce8e, ears: 'pointed', length: 0.85, legs: 0.5, tail: 'curl', bow: 0xff7fa8, fluffy: true },
    poodle: { fur: 0xe8b98a, chest: 0xedc9a0, ears: 'floppy', length: 0.95, legs: 0.7, tail: 'pom', bow: 0xff7fa8, fluffy: true },
    shiba: { fur: 0xd9803a, chest: 0xfff3e0, ears: 'pointed', length: 1, legs: 0.66, tail: 'curl', cheeks: 0xfff3e0 },
    cavalier: { fur: 0xfaf8f2, chest: 0xffffff, ears: 'floppy', length: 1, legs: 0.68, tail: 'long', cheeks: 0xa8552a, earColor: 0xa8552a },
};

const catLooks = {
    siamese: { fur: 0xf1e4cf, chest: 0xf8efe0, points: 0x5a4032, eyes: 0x6bb7f0 },
    calico: { fur: 0xffffff, chest: 0xffffff, points: 0x2b2b3a, patches: [0xf2994a, 0x2b2b3a], eyes: 0x9bd36a },
    tabby: { fur: 0x8e96a3, chest: 0xd8dce3, points: 0x5f6672, stripes: true, eyes: 0xf2b83d },
    ginger: { fur: 0xf5b070, chest: 0xfff0dc, points: 0xd9843a, stripes: true, eyes: 0x7ccb8a },
};

const birdLooks = {
    macaw: { body: 0xe8362e, belly: 0xee4a3f, head: 0xe8362e, wing: 0xf2c230, wingTip: 0x2f6fd0, tail: 0x2f6fd0, beak: 0xf4ede4, face: 0xffffff },
    bluegold: { body: 0x2f7fd6, belly: 0xf2b83d, head: 0xf2b83d, wing: 0x2f7fd6, wingTip: 0x1f5fb0, tail: 0x1f5fb0, beak: 0x2b2b2b, face: 0xffffff, cap: 0x4fae5a },
    africanGrey: { body: 0x8a8f98, belly: 0xa6abb3, head: 0x8a8f98, wing: 0x6d727b, wingTip: 0x5a5f68, tail: 0xd9382b, beak: 0x2b2b2b, face: 0xf2f2f2 },
    budgie: { body: 0x66c95a, belly: 0x7ed672, head: 0xf6e25a, wing: 0x5fbf57, wingTip: 0x3e8e44, tail: 0x4a7bd6, beak: 0xf2b83d, cheek: 0x4a7bd6, scale: 0.75 },
    cockatiel: { body: 0x9a9fa8, belly: 0xa9aeb6, head: 0xf6e25a, wing: 0x8a8f98, wingTip: 0x6d727b, tail: 0x6d727b, beak: 0x8a8f98, cheek: 0xf08a3a, crest: 0xf6e25a, scale: 0.82 },
    duckling: { body: 0xf6d84b, belly: 0xffe979, head: 0xf6d84b, wing: 0xffe979, wingTip: 0xf0c532, tail: 0xf0c532, beak: 0xef8b31, cheek: 0xfff2c6, scale: 0.82 },
};

const coatTextures = new Map();
const memorialTextures = new Set();

function createCoatTexture(pattern) {
    if (coatTextures.has(pattern)) {
        return coatTextures.get(pattern);
    }

    const canvas = document.createElement('canvas');
    canvas.width = 512;
    canvas.height = 256;
    const context = canvas.getContext('2d');
    context.fillStyle = '#fafafa';
    context.fillRect(0, 0, canvas.width, canvas.height);

    let seed = pattern === 'fur' ? 7919 : 104729;
    const random = () => {
        seed = (seed * 16807) % 2147483647;

        return (seed - 1) / 2147483646;
    };

    if (pattern === 'fur') {
        for (let index = 0; index < 1800; index += 1) {
            const x = random() * canvas.width;
            const y = random() * canvas.height;
            const length = 4 + random() * 13;
            const shade = Math.floor(218 + random() * 37);
            context.strokeStyle = `rgba(${shade}, ${shade}, ${shade}, ${0.12 + random() * 0.16})`;
            context.lineWidth = 0.35 + random() * 0.6;
            context.beginPath();
            context.moveTo(x, y);
            context.quadraticCurveTo(x + (random() - 0.5) * 2, y + length * 0.5, x + (random() - 0.5) * 4, y + length);
            context.stroke();
        }
    } else {
        for (let row = 0; row < 20; row += 1) {
            for (let column = -1; column < 34; column += 1) {
                const x = column * 16 + (row % 2) * 8;
                const y = row * 13;
                const shade = Math.floor(218 + random() * 37);
                context.strokeStyle = `rgba(${shade}, ${shade}, ${shade}, 0.22)`;
                context.lineWidth = 0.7;
                context.beginPath();
                context.moveTo(x - 6, y + 7);
                context.quadraticCurveTo(x, y - 2, x + 6, y + 7);
                context.stroke();
            }
        }
    }

    const texture = new THREE.CanvasTexture(canvas);
    texture.colorSpace = THREE.SRGBColorSpace;
    texture.wrapS = THREE.RepeatWrapping;
    texture.wrapT = THREE.RepeatWrapping;
    texture.anisotropy = 4;
    coatTextures.set(pattern, texture);

    return texture;
}

function findLook(species, looks, fallback) {
    const name = species.toLowerCase();
    const key = Object.keys(looks).find((candidate) => name.includes(candidate));

    return key ? { key, ...looks[key] } : { key: fallback, ...looks[fallback] };
}

function animalKind(species) {
    const name = species.toLowerCase();

    if (/bunny|rabbit/.test(name)) {
        return 'rabbit';
    }

    if (/cat|kitten|siamese|calico|tabby|ginger/.test(name)) {
        return 'cat';
    }

    if (/dog|puppy|maltese|corgi|husky|golden|samoyed|pomeranian|poodle|shiba|cavalier/.test(name)) {
        return 'dog';
    }

    return 'bird';
}

function material(color, roughness = 0.68) {
    return new THREE.MeshStandardMaterial({ color, roughness });
}

function coatMaterial(color, pattern = 'fur') {
    return new THREE.MeshPhysicalMaterial({
        color,
        map: createCoatTexture(pattern),
        bumpMap: createCoatTexture(pattern),
        bumpScale: pattern === 'fur' ? 0.018 : 0.009,
        roughness: pattern === 'fur' ? 0.92 : 0.74,
        clearcoat: pattern === 'fur' ? 0 : 0.08,
        clearcoatRoughness: 0.82,
    });
}

function parseHexColor(value) {
    return typeof value === 'string' && /^#[\da-f]{6}$/i.test(value)
        ? Number.parseInt(value.slice(1), 16)
        : null;
}

function sphere(radius, color, scale = [1, 1, 1], pattern = null) {
    const mesh = new THREE.Mesh(
        new THREE.SphereGeometry(radius, 48, 32),
        pattern === null ? material(color) : coatMaterial(color, pattern),
    );
    mesh.scale.set(...scale);

    return mesh;
}

function furSphere(radius, color, scale = [1, 1, 1]) {
    return sphere(radius, color, scale, 'fur');
}

function featherSphere(radius, color, scale = [1, 1, 1]) {
    return sphere(radius, color, scale, 'feather');
}

function eyeSphere(radius, color, scale = [1, 1, 1]) {
    const mesh = new THREE.Mesh(
        new THREE.SphereGeometry(radius, 32, 24),
        new THREE.MeshPhysicalMaterial({
            color,
            roughness: 0.18,
            clearcoat: 1,
            clearcoatRoughness: 0.08,
        }),
    );
    mesh.scale.set(...scale);

    return mesh;
}

function add(parent, object, x, y, z) {
    object.position.set(x, y, z);
    parent.add(object);

    return object;
}

function addEyes(parent, color, spacing, y, z, size = 0.085) {
    const eyes = [];

    [-1, 1].forEach((side) => {
        const eye = new THREE.Group();
        add(eye, eyeSphere(size, color, [1, 1.1, 0.6]), 0, 0, 0);
        add(eye, sphere(size * 0.3, 0xffffff, [1, 1, 0.7]), size * 0.3, size * 0.35, size * 0.65);
        add(parent, eye, side * spacing, y, z);
        eyes.push(eye);
    });

    return eyes;
}

function addWhiskers(parent, color = 0x766e69) {
    const whiskerMaterial = new THREE.MeshStandardMaterial({
        color,
        roughness: 0.88,
    });

    [-1, 1].forEach((side) => {
        for (let index = 0; index < 3; index += 1) {
            const offset = index - 1;
            const start = new THREE.Vector3(side * 0.16, -0.22 + offset * 0.04, 0.58);
            const middle = new THREE.Vector3(side * 0.37, -0.2 + offset * 0.07, 0.62);
            const end = new THREE.Vector3(side * (0.62 + index * 0.025), -0.17 + offset * 0.14, 0.56);
            const curve = new THREE.QuadraticBezierCurve3(start, middle, end);
            const whisker = new THREE.Mesh(
                new THREE.TubeGeometry(curve, 12, 0.006, 5, false),
                whiskerMaterial,
            );
            parent.add(whisker);
        }
    });
}

function buildDog(species, parent, coatColor) {
    const look = findLook(species, dogLooks, 'golden');
    look.fur = coatColor ?? look.fur;
    const dog = new THREE.Group();
    const length = look.length ?? 1;
    const bodyY = (look.legs ?? 0.6) + 0.1;
    const headY = (look.legs ?? 0.6) + 0.95;
    const headZ = 0.95 * length;
    const bodyGroup = add(dog, new THREE.Group(), 0, bodyY, 0);
    const body = add(bodyGroup, furSphere(0.7, look.fur, [0.95, look.fluffy ? 0.95 : 0.78, 1.45 * length]), 0, 0, 0);

    add(bodyGroup, furSphere(0.45, look.chest, [0.95, 1.05, 0.78]), 0, 0.06, 0.77 * length);

    if (look.fluffy) {
        [-1, 1].forEach((side) => {
            add(bodyGroup, furSphere(0.42, look.fur, [1, 1, 0.85]), side * 0.48, 0.15, -0.55);
        });
    }

    const legs = [];
    [-1, 1].forEach((side) => {
        [-0.62 * length, 0.62 * length].forEach((z) => {
            const leg = new THREE.Group();
            const lengthLeg = look.legs ?? 0.6;
            add(leg, new THREE.Mesh(
                new THREE.CylinderGeometry(0.12, 0.14, lengthLeg, 16),
                coatMaterial(look.fur),
            ), 0, lengthLeg / 2, 0);
            add(leg, furSphere(0.16, look.chest, [1, 0.55, 1.25]), 0, 0.06, 0.06);
            [-1, 0, 1].forEach((toe) => {
                add(leg, furSphere(0.065, look.chest, [0.9, 0.62, 1]), toe * 0.085, 0.045, 0.17);
            });
            add(dog, leg, side * 0.35, 0, z);
            legs.push({ group: leg, side, isFront: z > 0 });
        });
    });

    const head = new THREE.Group();
    add(bodyGroup, head, 0, headY - bodyY, headZ);
    head.add(furSphere(0.5, look.fur, [1, 1, 0.95]));
    [-1, 1].forEach((side) => {
        add(head, furSphere(0.17, look.cheeks ?? look.chest, [0.9, 0.7, 0.8]), side * 0.12, -0.17, 0.47);
    });
    add(head, eyeSphere(0.09, 0x28232b, [1.25, 0.85, 0.72]), 0, -0.19, 0.63);

    const jaw = new THREE.Group();
    add(jaw, sphere(0.13, 0x44343a, [1, 0.42, 0.8]), 0, -0.29, 0.45);
    add(jaw, sphere(0.055, 0xe58c9b, [0.8, 0.3, 0.7]), 0, -0.34, 0.52);
    head.add(jaw);
    jaw.visible = false;

    const eyes = addEyes(head, look.eyes ?? 0x28232b, 0.2, 0.12, 0.43, 0.075);
    const ears = [];
    [-1, 1].forEach((side) => {
        const ear = new THREE.Group();
        if (look.ears === 'floppy') {
            add(ear, furSphere(0.22, look.earColor ?? look.fur, [0.68, 1.55, 0.75]), 0, -0.2, 0);
            ear.rotation.z = side * 0.25;
        } else {
            const outerEar = new THREE.Mesh(
                new THREE.ConeGeometry(0.21, 0.62, 4),
                coatMaterial(look.earColor ?? look.fur),
            );
            add(ear, outerEar, 0, 0.24, 0);
            add(ear, new THREE.Mesh(new THREE.ConeGeometry(0.12, 0.4, 4), material(0xe58c9b)), 0, 0.2, 0.08);
            ear.rotation.z = -side * 0.18;
        }
        add(head, ear, side * 0.34, 0.36, -0.03);
        ears.push({ group: ear, side, base: ear.rotation.z });
    });

    if (look.mask) {
        [-1, 1].forEach((side) => {
            add(head, furSphere(0.1, look.chest, [0.8, 1.5, 0.35]), side * 0.13, 0.12, 0.48);
        });
    }

    if (look.bow) {
        add(head, sphere(0.12, look.bow, [1.3, 0.75, 0.7]), 0, 0.55, 0.04);
    }

    const tail = new THREE.Group();
    add(bodyGroup, tail, 0, 0.35, -1.05 * length);
    if (look.tail === 'curl' || look.tail === 'pom') {
        for (let index = 0; index < 6; index += 1) {
            const progress = index / 5;
            add(tail, furSphere(0.16 - progress * 0.035, look.fur), 0, Math.sin(progress * Math.PI * 0.8) * 0.38, progress * 0.52);
        }
    } else {
        add(tail, furSphere(0.12, look.fur, [0.85, 0.85, 2.7]), 0, 0, -0.27);
    }

    parent.add(dog);
    body.userData.baseScaleY = body.scale.y;

    return { root: dog, body, bodyGroup, head, eyes, ears, tail, legs, jaw, kind: 'dog' };
}

function buildCat(species, parent, rabbit = false, coatColor = null) {
    const look = findLook(species, catLooks, 'ginger');
    const furColor = coatColor ?? (rabbit ? 0xe6d8cf : look.fur);
    const animal = new THREE.Group();
    const bodyGroup = add(animal, new THREE.Group(), 0, 0.92, -0.1);
    const body = add(bodyGroup, furSphere(0.78, furColor, [0.95, 0.95, 1.25]), 0, 0, 0);
    add(bodyGroup, furSphere(0.4, look.chest, [1, 1.15, 0.7]), 0, -0.17, 0.65);

    const legs = [];
    [-1, 1].forEach((side) => {
        const haunch = add(animal, new THREE.Group(), side * 0.62, 0.37, 0.2);
        haunch.add(furSphere(0.34, furColor, [1, 0.78, 1.1]));
        legs.push({ group: haunch, side, isFront: false });

        const paw = add(animal, new THREE.Group(), side * 0.32, 0.17, 0.8);
        paw.add(furSphere(0.2, look.chest, [1, 0.55, 1.2]));
        [-1, 0, 1].forEach((toe) => {
            add(paw, furSphere(0.075, look.chest, [0.9, 0.62, 1]), toe * 0.095, -0.035, 0.17);
        });
        legs.push({ group: paw, side, isFront: true });
    });

    const head = new THREE.Group();
    add(bodyGroup, head, 0, 0.98, 0.53);
    head.add(furSphere(0.58, furColor));
    add(head, furSphere(0.28, look.chest, [1.15, 0.78, 0.7]), 0, -0.22, 0.43);
    add(head, sphere(0.055, 0xc77d83, [1.2, 0.78, 0.7]), 0, -0.2, 0.67);
    add(head, sphere(0.11, look.chest, [1.2, 0.72, 0.62]), -0.12, -0.22, 0.55);
    add(head, sphere(0.11, look.chest, [1.2, 0.72, 0.62]), 0.12, -0.22, 0.55);
    addWhiskers(head, rabbit ? 0x8c8176 : 0x766e69);

    const jaw = new THREE.Group();
    add(jaw, sphere(0.12, 0x49343b, [1, 0.38, 0.72]), 0, -0.32, 0.46);
    add(jaw, sphere(0.05, 0xe58c9b, [0.8, 0.28, 0.65]), 0, -0.36, 0.52);
    head.add(jaw);
    jaw.visible = false;

    const eyes = addEyes(head, look.eyes, 0.24, 0.08, 0.51, 0.085);
    const ears = [];
    [-1, 1].forEach((side) => {
        const ear = new THREE.Group();
        const earHeight = rabbit ? 0.9 : 0.56;
        add(ear, furSphere(0.2, rabbit ? furColor : (look.points ?? furColor), [0.58, earHeight, 0.36]), 0, earHeight * 0.45, 0);
        add(ear, sphere(0.11, 0xeaa9b5, [0.5, earHeight * 0.72, 0.28]), 0, earHeight * 0.42, 0.08);
        add(head, ear, side * 0.38, rabbit ? 0.27 : 0.38, -0.02);
        ears.push({ group: ear, side, base: ear.rotation.z });
    });

    if (look.patches) {
        add(bodyGroup, furSphere(0.31, look.patches[0], [1, 0.85, 0.5]), -0.63, 0.18, 0.28);
        add(head, furSphere(0.22, look.patches[1], [1, 0.8, 0.5]), 0.32, 0.34, 0.28);
    } else if (look.stripes) {
        [-1, 1].forEach((side) => {
            add(bodyGroup, furSphere(0.1, look.points, [0.55, 1.3, 0.35]), side * 0.68, 0.13, 0.48);
        });
        add(head, furSphere(0.08, look.points, [0.45, 1.4, 0.3]), 0, 0.47, 0.48);
    } else if (look.points) {
        [-1, 1].forEach((side) => {
            add(bodyGroup, furSphere(0.17, look.points, [0.75, 0.75, 0.6]), side * 0.64, 0.03, 0.35);
        });
        [-1, 1].forEach((side) => {
            add(head, furSphere(0.2, look.points, [1, 0.8, 0.5]), side * 0.34, 0.24, 0.28);
        });
    }

    const tail = new THREE.Group();
    add(bodyGroup, tail, 0.56, 0.13, -0.74);
    for (let index = 0; index < 7; index += 1) {
        const progress = index / 6;
        add(tail, furSphere(0.13 - progress * 0.025, furColor), progress * 0.38, progress * 0.23, -progress * 0.22);
    }

    parent.add(animal);
    body.userData.baseScaleY = body.scale.y;

    return { root: animal, body, bodyGroup, head, eyes, ears, tail, legs, jaw, kind: rabbit ? 'rabbit' : 'cat' };
}

function buildBird(species, parent, coatColor) {
    const name = species.toLowerCase();
    const birdKey = name.includes('blue-and-gold') || name.includes('blue and gold')
        ? 'bluegold'
        : name.includes('african grey')
            ? 'africanGrey'
            : name.includes('cockatiel') || name.includes('canary')
                ? 'cockatiel'
                : name.includes('macaw')
                    ? 'macaw'
                    : name.includes('duck')
                        ? 'duckling'
                        : 'budgie';
    const look = { key: birdKey, ...birdLooks[birdKey] };
    look.body = coatColor ?? look.body;
    look.head = coatColor ?? look.head;
    const bird = new THREE.Group();
    const perch = new THREE.Group();
    add(perch, new THREE.Mesh(new THREE.CylinderGeometry(0.1, 0.13, 3.2, 16), material(0xa8723c)), 0, 0, 0);
    perch.children[0].rotation.z = Math.PI / 2;
    add(perch, new THREE.Mesh(new THREE.CylinderGeometry(0.67, 0.75, 0.12, 28), material(0x8a5a30)), 0, -0.48, 0);
    add(parent, perch, 0, 0.74, 0);

    const bodyGroup = add(bird, new THREE.Group(), 0, 1.72, 0);
    const body = add(bodyGroup, featherSphere(0.68, look.body, [0.82, 1.1, 0.72]), 0, 0, 0);
    add(bodyGroup, featherSphere(0.5, look.belly, [0.86, 0.9, 0.5]), 0, -0.1, 0.31);
    const head = new THREE.Group();
    add(bodyGroup, head, 0, 0.98, 0.08);
    head.add(featherSphere(0.48, look.head));
    if (look.cap) {
        add(head, featherSphere(0.49, look.cap, [1, 0.52, 1]), 0, 0.2, -0.03);
    }
    if (look.crest) {
        for (let index = -1; index <= 1; index += 1) {
            const feather = new THREE.Mesh(new THREE.ConeGeometry(0.09, 0.45, 8), material(look.crest));
            feather.rotation.x = -0.55;
            add(head, feather, index * 0.1, 0.53, -0.08);
        }
    }
    if (look.cheek) {
        [-1, 1].forEach((side) => add(head, featherSphere(0.15, look.cheek, [1, 1, 0.45]), side * 0.34, -0.12, 0.34));
    }

    const eyes = addEyes(head, 0x19171a, 0.27, 0.08, 0.38, 0.105);
    const beak = new THREE.Group();
    const upperBeak = new THREE.Mesh(new THREE.ConeGeometry(0.22, 0.38, 5), material(look.beak));
    upperBeak.rotation.x = Math.PI / 2;
    add(beak, upperBeak, 0, -0.05, 0.12);
    const lowerBeak = new THREE.Mesh(new THREE.ConeGeometry(0.13, 0.24, 5), material(look.beak));
    lowerBeak.rotation.x = -Math.PI / 2;
    add(beak, lowerBeak, 0, -0.2, 0.13);
    add(head, beak, 0, -0.18, 0.38);

    const wings = [];
    [-1, 1].forEach((side) => {
        const wing = new THREE.Group();
        add(wing, featherSphere(0.42, look.wing, [0.38, 1.08, 0.55]), 0, -0.38, 0);
        add(wing, featherSphere(0.29, look.wingTip, [0.3, 0.85, 0.45]), 0, -0.94, 0.02);
        add(bodyGroup, wing, side * 0.58, 0.33, 0.05);
        wings.push({ group: wing, side });
    });

    const tail = add(bodyGroup, new THREE.Group(), 0, -0.62, -0.43);
    [-1, 0, 1].forEach((side) => {
        const feather = featherSphere(0.15, look.tail, [0.55, 1.5, 0.25]);
        feather.rotation.z = side * 0.18;
        add(tail, feather, side * 0.13, -0.12, -0.05);
    });
    [-1, 1].forEach((side) => {
        const leg = new THREE.Mesh(new THREE.CylinderGeometry(0.045, 0.045, 0.38, 10), material(0xd28a53));
        add(bird, leg, side * 0.2, 0.9, 0.08);
        add(bird, sphere(0.12, 0xd28a53, [1.2, 0.35, 1]), side * 0.2, 0.72, 0.12);
        [-1, 0, 1].forEach((toe) => {
            const footToe = new THREE.Mesh(new THREE.CylinderGeometry(0.035, 0.025, 0.24, 8), material(0xd28a53));
            footToe.rotation.x = Math.PI / 2;
            add(bird, footToe, side * 0.2 + toe * 0.055, 0.7, 0.23);
        });
    });

    parent.add(bird);
    body.userData.baseScaleY = body.scale.y;

    return { root: bird, body, bodyGroup, head, eyes, wings, beak, tail, kind: 'bird' };
}

function buildSceneEnvironment(scene, kind) {
    const floorColor = kind === 'cat' ? 0xe8d2b0 : kind === 'bird' ? 0xbfe0b0 : 0xcfe8c0;
    const floor = new THREE.Mesh(new THREE.CircleGeometry(3.6, 56), material(floorColor));
    floor.rotation.x = -Math.PI / 2;
    floor.position.y = -0.015;
    floor.receiveShadow = true;
    scene.add(floor);

    const shadow = new THREE.Mesh(
        new THREE.CircleGeometry(kind === 'bird' ? 0.95 : 1.35, 40),
        new THREE.MeshBasicMaterial({ color: 0x554b45, transparent: true, opacity: 0.16 }),
    );
    shadow.rotation.x = -Math.PI / 2;
    shadow.position.y = 0.008;
    shadow.material.depthWrite = false;
    scene.add(shadow);

    if (kind !== 'bird') {
        const flowerColors = [0xf3a6c0, 0xffffff, 0xffd35c, 0xb9a6f0];
        for (let index = 0; index < 14; index += 1) {
            const angle = (index / 14) * Math.PI * 2;
            const radius = 3.05 + (index % 3) * 0.12;
            const x = Math.cos(angle) * radius;
            const z = Math.sin(angle) * radius;
            const stem = new THREE.Mesh(new THREE.CylinderGeometry(0.018, 0.018, 0.24, 6), material(0x4f9a52));
            add(scene, stem, x, 0.12, z);
            add(scene, sphere(0.095, flowerColors[index % flowerColors.length]), x, 0.25, z);
        }
    }

    return shadow;
}

function buildPet(species, parent, coatColor) {
    const kind = animalKind(species);
    if (kind === 'dog') {
        return buildDog(species, parent, coatColor);
    }
    if (kind === 'cat') {
        return buildCat(species, parent, false, coatColor);
    }
    if (kind === 'rabbit') {
        return buildCat(species, parent, true, coatColor);
    }

    return buildBird(species, parent, coatColor);
}

function buildHatchingEgg(parent, shellColor) {
    const root = new THREE.Group();
    const thetaCut = Math.acos(0.3);
    const yCut = Math.cos(thetaCut) * 1.15;
    const zigzag = (angle) => {
        const progress = ((angle / (Math.PI * 2) * 7) % 1 + 1) % 1;
        return (Math.abs(progress * 2 - 1) - 0.5) * 0.16;
    };
    const eggPoint = (theta) => {
        const vertical = Math.cos(theta);

        return new THREE.Vector2(
            Math.max(0.85 * Math.sin(theta) * (1 - 0.14 * vertical), 0.0001),
            vertical * 1.15,
        );
    };
    const createShellGeometry = (start, end) => {
        const points = [];
        for (let index = 0; index <= 48; index += 1) {
            points.push(eggPoint(start + (end - start) * index / 48));
        }

        const geometry = new THREE.LatheGeometry(points, 80);
        const positions = geometry.attributes.position;
        for (let index = 0; index < positions.count; index += 1) {
            if (Math.abs(positions.getY(index) - yCut) < 0.00001) {
                positions.setY(
                    index,
                    positions.getY(index) + zigzag(Math.atan2(positions.getZ(index), positions.getX(index))),
                );
            }
        }
        positions.needsUpdate = true;
        geometry.computeVertexNormals();

        return geometry;
    };

    const color = parseHexColor(shellColor) ?? 0xf7dfcf;
    const shellMaterial = new THREE.MeshStandardMaterial({
        color,
        roughness: 0.55,
        side: THREE.DoubleSide,
    });
    const lowerShell = new THREE.Mesh(createShellGeometry(thetaCut, Math.PI), shellMaterial);
    root.add(lowerShell);

    const cap = new THREE.Group();
    cap.add(new THREE.Mesh(createShellGeometry(0, thetaCut), shellMaterial));
    root.add(cap);

    const crackPositions = [];
    const surfacePoint = (angle, y) => {
        const vertical = y / 1.15;
        const radius = 0.85 * Math.sqrt(Math.max(0, 1 - vertical * vertical))
            * (1 - 0.14 * vertical) * 1.012;

        return new THREE.Vector3(radius * Math.cos(angle), y, radius * Math.sin(angle));
    };
    const addCrackSegment = (start, end) => {
        crackPositions.push(start.x, start.y, start.z, end.x, end.y, end.z);
    };
    const seamSegments = 84;
    for (let index = 0; index < seamSegments; index += 1) {
        const startAngle = index / seamSegments * Math.PI * 2;
        const endAngle = (index + 1) / seamSegments * Math.PI * 2;
        addCrackSegment(
            surfacePoint(startAngle, yCut + zigzag(startAngle)),
            surfacePoint(endAngle, yCut + zigzag(endAngle)),
        );
    }

    [8, 23, 40, 58, 71].forEach((index, branch) => {
        const startAngle = index / seamSegments * Math.PI * 2;
        const direction = branch % 2 === 0 ? -1 : 1;
        let previous = surfacePoint(startAngle, yCut + zigzag(startAngle));
        for (let step = 1; step <= 5; step += 1) {
            const angle = startAngle + Math.sin(branch * 3 + step * 2) * 0.07;
            const current = surfacePoint(angle, yCut + zigzag(startAngle) + direction * 0.07 * step);
            addCrackSegment(previous, current);
            previous = current;
        }
    });

    const crackGeometry = new THREE.BufferGeometry();
    crackGeometry.setAttribute('position', new THREE.Float32BufferAttribute(crackPositions, 3));
    crackGeometry.setDrawRange(0, 0);
    crackGeometry.computeBoundingSphere();
    const cracks = new THREE.LineSegments(
        crackGeometry,
        new THREE.LineBasicMaterial({
            color: new THREE.Color(color).multiplyScalar(0.4),
            transparent: true,
            opacity: 0.9,
        }),
    );
    root.add(cracks);
    parent.add(root);

    return {
        root,
        cap,
        cracks,
        crackSegmentCount: crackPositions.length / 6,
    };
}

function createActivityProps(parent, kind) {
    const bowl = new THREE.Group();
    add(parent, bowl, 0, kind === 'bird' ? 0.78 : 0.08, kind === 'bird' ? 0.92 : 1.35);

    const bowlWall = new THREE.Mesh(
        new THREE.CylinderGeometry(0.31, 0.25, 0.14, 24, 1, true),
        material(0x7a9a91),
    );
    add(bowl, bowlWall, 0, 0.07, 0);
    add(bowl, new THREE.Mesh(
        new THREE.CylinderGeometry(0.25, 0.25, 0.025, 24),
        material(0xa9d0c3),
    ), 0, 0.015, 0);
    const rim = new THREE.Mesh(new THREE.TorusGeometry(0.29, 0.035, 8, 24), material(0xbde2d4));
    rim.rotation.x = Math.PI / 2;
    add(bowl, rim, 0, 0.13, 0);

    const food = [];
    [-0.1, 0.04, 0.15].forEach((x, index) => {
        const piece = sphere(0.075, [0xd98b52, 0xe7a75f, 0xc87745][index], [1, 0.75, 1]);
        add(bowl, piece, x, 0.16, index % 2 === 0 ? 0.06 : -0.07);
        food.push(piece);
    });
    bowl.visible = false;

    const toy = new THREE.Group();
    if (kind === 'bird') {
        add(toy, sphere(0.16, 0xe8b84f), 0, 0, 0);
        const bellLoop = new THREE.Mesh(new THREE.TorusGeometry(0.13, 0.025, 8, 16), material(0xf6d878));
        add(toy, bellLoop, 0, 0.15, 0);
        add(toy, sphere(0.035, 0x76513b), 0, -0.16, 0);
    } else {
        add(toy, sphere(0.2, 0xf07991), 0, 0, 0);
        [-1, 1].forEach((side) => {
            const stripe = new THREE.Mesh(new THREE.TorusGeometry(0.205, 0.018, 6, 18), material(0xffd4bd));
            stripe.rotation.y = side * 0.68;
            add(toy, stripe, 0, 0, 0);
        });
    }
    parent.add(toy);
    toy.visible = false;

    const createParticles = (count, color, radius) => Array.from({ length: count }, () => {
        const particle = new THREE.Mesh(
            new THREE.SphereGeometry(radius, 10, 8),
            new THREE.MeshBasicMaterial({ color, transparent: true, opacity: 0, depthWrite: false }),
        );
        particle.visible = false;
        parent.add(particle);

        return particle;
    });

    const bubbles = createParticles(5, 0xa6e8ed, 0.075);
    const drops = createParticles(5, 0x79cfe4, 0.05);

    return { bowl, food, toy, bubbles, drops };
}

function buildMemorial(parent, petName, diedAt) {
    const memorial = new THREE.Group();
    const soil = new THREE.Mesh(
        new THREE.SphereGeometry(1, 40, 28),
        material(0x75634f, 1),
    );
    soil.scale.set(1.35, 0.17, 0.82);
    add(memorial, soil, 0, 0.08, 0.2);

    const stoneMaterial = new THREE.MeshStandardMaterial({
        color: 0xb8b6ad,
        roughness: 0.92,
        metalness: 0.02,
    });
    const plinth = new THREE.Mesh(new THREE.BoxGeometry(1.62, 0.18, 0.72), stoneMaterial);
    add(memorial, plinth, 0, 0.2, 0);

    const outline = new THREE.Shape();
    outline.moveTo(-0.62, 0);
    outline.lineTo(-0.62, 1.05);
    outline.bezierCurveTo(-0.62, 1.42, -0.34, 1.56, 0, 1.56);
    outline.bezierCurveTo(0.34, 1.56, 0.62, 1.42, 0.62, 1.05);
    outline.lineTo(0.62, 0);
    outline.closePath();

    const headstone = new THREE.Mesh(
        new THREE.ExtrudeGeometry(outline, {
            depth: 0.18,
            bevelEnabled: true,
            bevelSegments: 3,
            steps: 1,
            bevelSize: 0.045,
            bevelThickness: 0.04,
            curveSegments: 14,
        }),
        stoneMaterial,
    );
    headstone.position.set(0, 0.27, -0.09);
    headstone.castShadow = true;
    headstone.receiveShadow = true;
    memorial.add(headstone);

    const plaqueCanvas = document.createElement('canvas');
    plaqueCanvas.width = 512;
    plaqueCanvas.height = 320;
    const plaqueContext = plaqueCanvas.getContext('2d');
    plaqueContext.fillStyle = '#aaa99f';
    plaqueContext.fillRect(0, 0, plaqueCanvas.width, plaqueCanvas.height);
    plaqueContext.strokeStyle = '#77766f';
    plaqueContext.lineWidth = 5;
    plaqueContext.strokeRect(14, 14, plaqueCanvas.width - 28, plaqueCanvas.height - 28);
    plaqueContext.textAlign = 'center';
    plaqueContext.fillStyle = '#55564f';
    plaqueContext.font = 'italic 27px Georgia, serif';
    plaqueContext.fillText('In loving memory', 256, 68);
    plaqueContext.fillStyle = '#343630';
    plaqueContext.font = 'bold 42px Georgia, serif';
    plaqueContext.fillText(petName, 256, 144, 440);
    plaqueContext.fillStyle = '#55564f';
    plaqueContext.font = 'italic 25px Georgia, serif';
    plaqueContext.fillText('Forever in our hearts', 256, 202);
    plaqueContext.font = '22px Georgia, serif';
    plaqueContext.fillText(diedAt, 256, 254);

    const plaqueTexture = new THREE.CanvasTexture(plaqueCanvas);
    plaqueTexture.colorSpace = THREE.SRGBColorSpace;
    plaqueTexture.anisotropy = 4;
    memorialTextures.add(plaqueTexture);
    const plaque = new THREE.Mesh(
        new THREE.PlaneGeometry(0.98, 0.62),
        new THREE.MeshStandardMaterial({
            map: plaqueTexture,
            roughness: 0.92,
            metalness: 0.02,
        }),
    );
    add(memorial, plaque, 0, 1.12, 0.105);

    const stemMaterial = material(0x4e7951);
    const petalMaterial = material(0xe9d9cc);
    const flowerCenterMaterial = material(0xe2b85f);
    [-1, 1].forEach((side) => {
        const flower = new THREE.Group();
        add(memorial, flower, side * 0.88, 0.14, 0.53);
        const stem = new THREE.Mesh(new THREE.CylinderGeometry(0.018, 0.025, 0.28, 8), stemMaterial);
        add(flower, stem, 0, 0.14, 0);
        add(flower, furSphere(0.11, 0x73936a, [1.7, 0.35, 0.55]), side * -0.06, 0.13, 0);

        for (let petal = 0; petal < 6; petal += 1) {
            const angle = petal / 6 * Math.PI * 2;
            add(flower, sphere(0.055, petalMaterial, [0.8, 0.55, 1]), Math.cos(angle) * 0.075, 0.32, Math.sin(angle) * 0.075);
        }
        add(flower, sphere(0.045, flowerCenterMaterial), 0, 0.33, 0);
    });

    const fireflies = Array.from({ length: 4 }, (_, index) => {
        const light = new THREE.Mesh(
            new THREE.SphereGeometry(0.035, 12, 10),
            new THREE.MeshBasicMaterial({
                color: 0xffe6a1,
                transparent: true,
                opacity: 0.8,
                depthWrite: false,
            }),
        );
        const center = new THREE.Vector3(
            (index % 2 === 0 ? -1 : 1) * (0.78 + (index % 3) * 0.12),
            0.72 + (index % 3) * 0.22,
            0.18 - (index % 2) * 0.32,
        );
        memorial.add(light);

        return { light, center, phase: index * 1.7 };
    });

    parent.add(memorial);

    return { root: memorial, fireflies, plaqueTexture };
}

function createViewer(viewer) {
    const canvas = viewer.querySelector('[data-pet-canvas]');
    const context = canvas.getContext('webgl2', { alpha: true, antialias: true });

    if (context === null) {
        console.warn('WebGL 2 is unavailable. The 3D pet cannot be displayed in this browser.');
        viewer.querySelector('[data-pet-unavailable]').hidden = false;

        return null;
    }

    const renderer = new THREE.WebGLRenderer({ canvas, context, alpha: true, antialias: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.75));
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.15;
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(36, 1, 0.1, 100);
    camera.position.set(0, 2.65, 7.5);
    camera.lookAt(0, 1.35, 0);

    scene.add(new THREE.HemisphereLight(0xfff7eb, 0x858d76, 2.15));
    const sunlight = new THREE.DirectionalLight(0xffffff, 2.5);
    sunlight.position.set(3.5, 6, 4.5);
    sunlight.castShadow = true;
    sunlight.shadow.mapSize.set(1024, 1024);
    sunlight.shadow.camera.left = -4;
    sunlight.shadow.camera.right = 4;
    sunlight.shadow.camera.top = 5;
    sunlight.shadow.camera.bottom = -2;
    sunlight.shadow.bias = -0.00025;
    sunlight.shadow.normalBias = 0.025;
    scene.add(sunlight);
    const fillLight = new THREE.DirectionalLight(0xffd8c0, 0.85);
    fillLight.position.set(-4, 3, 1);
    scene.add(fillLight);
    const rimLight = new THREE.DirectionalLight(0xd8e8ff, 0.7);
    rimLight.position.set(-2, 4, -4);
    scene.add(rimLight);

    const group = new THREE.Group();
    scene.add(group);
    const species = viewer.dataset.petSpecies || 'Puppy';
    const kind = animalKind(species);
    const isDeceased = viewer.dataset.petDeceased === 'true';
    const shadow = buildSceneEnvironment(group, kind);
    const pet = isDeceased
        ? { root: new THREE.Group(), kind }
        : buildPet(species, group, parseHexColor(viewer.dataset.petCoatColor));
    if (isDeceased) {
        pet.root.visible = false;
        group.add(pet.root);
    }
    pet.root.traverse((object) => {
        if (object.isMesh) {
            object.castShadow = true;
            object.receiveShadow = true;
        }
    });
    const memorial = isDeceased
        ? buildMemorial(group, viewer.dataset.petName || species, viewer.dataset.petDiedAt || '')
        : null;
    const activityProps = createActivityProps(group, kind);
    let action = viewer.dataset.petAction || '';
    let hatchEgg = null;
    let hatchCompleted = false;
    const hatchTitle = viewer.closest('.pet-reveal')?.querySelector('[data-hatch-title]') ?? null;
    const hatchMessage = viewer.closest('.pet-reveal')?.querySelector('[data-hatch-message]') ?? null;

    let active = true;
    let dragging = false;
    let startX = 0;
    let startY = 0;
    let moved = 0;
    let rotationY = 0;
    let rotationX = 0;
    let lastInteraction = 0;
    let tapAt = -10;
    const startTime = performance.now();
    let actionStartedAt = startTime;
    const idlePhase = ((Number(viewer.dataset.petId) || species.length) * 2.399) % (Math.PI * 2);

    function startHatchSequence() {
        if (hatchEgg === null) {
            hatchEgg = buildHatchingEgg(group, viewer.dataset.eggColor);
        }

        hatchEgg.root.visible = true;
        hatchEgg.root.position.set(0, 1.5, -0.15);
        hatchEgg.root.rotation.set(0, 0, 0);
        hatchEgg.cap.position.set(0, 0, 0);
        hatchEgg.cap.rotation.set(0, 0, 0);
        hatchEgg.cracks.visible = true;
        hatchEgg.cracks.geometry.setDrawRange(0, 0);
        pet.root.visible = false;
        pet.root.position.set(0, 0, 0);
        pet.root.scale.setScalar(1);
        hatchCompleted = false;

        if (hatchTitle) {
            hatchTitle.textContent = 'Your egg is hatching!';
        }
        if (hatchMessage) {
            hatchMessage.textContent = 'A surprise friend is breaking out of the shell.';
        }
    }

    if (action === 'hatch') {
        startHatchSequence();
    }

    function resize() {
        const { width, height } = viewer.getBoundingClientRect();
        if (width < 1 || height < 1) {
            return;
        }

        renderer.setSize(width, height, false);
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
    }

    const resizeObserver = new ResizeObserver(resize);
    resizeObserver.observe(viewer);
    resize();

    canvas.addEventListener('pointerdown', (event) => {
        dragging = true;
        startX = event.clientX;
        startY = event.clientY;
        moved = 0;
        lastInteraction = performance.now();
        canvas.setPointerCapture(event.pointerId);
        canvas.classList.add('is-dragging');
        event.preventDefault();
    });

    canvas.addEventListener('pointermove', (event) => {
        if (!dragging) {
            return;
        }

        const deltaX = event.clientX - startX;
        const deltaY = event.clientY - startY;
        moved += Math.abs(deltaX) + Math.abs(deltaY);
        rotationY += deltaX * 0.009;
        rotationX = THREE.MathUtils.clamp(rotationX + deltaY * 0.004, -0.28, 0.3);
        startX = event.clientX;
        startY = event.clientY;
        lastInteraction = performance.now();
    });

    const stopDragging = () => {
        if (dragging && moved < 7) {
            tapAt = performance.now();
        }
        dragging = false;
        canvas.classList.remove('is-dragging');
    };

    canvas.addEventListener('pointerup', stopDragging);
    canvas.addEventListener('pointercancel', stopDragging);
    canvas.addEventListener('lostpointercapture', stopDragging);

    function animate(now) {
        if (!active || document.hidden) {
            return;
        }

        const time = (now - startTime) / 1000;
        const actionElapsed = now - actionStartedAt;
        const actionDuration = actionDurations[action] || 2400;
        const actionActive = action !== '' && actionElapsed < actionDuration;
        const actionProgress = Math.min(actionElapsed / actionDuration, 1);
        const actionSeconds = actionElapsed / 1000;
        const actionWeight = actionActive
            ? Math.min(1, actionElapsed / 600, (actionDuration - actionElapsed) / 600)
            : 0;
        const actionMotion = Math.sin(actionSeconds * Math.PI * 1.25 + idlePhase);
        const restPose = action === 'rest' ? actionWeight : 0;
        const feedPose = action === 'feed' ? actionWeight : 0;
        const cleanPose = action === 'clean' ? actionWeight : 0;
        const playPose = action === 'play' ? actionWeight : 0;
        const tapElapsed = (now - tapAt) / 1000;
        const jump = tapElapsed >= 0 && tapElapsed < 0.72
            ? Math.sin((tapElapsed / 0.72) * Math.PI) * 0.72
            : 0;
        const playStride = Math.max(0, Math.sin(actionSeconds * 2.1 + idlePhase)) ** 5;
        const actionJump = actionActive && ['play', 'treat'].includes(action)
            ? (action === 'play' ? playStride * 0.38 : Math.max(0, actionMotion) * 0.32)
            : 0;
        const idleRotation = performance.now() - lastInteraction > 2600
            ? Math.sin(time * 0.32 + idlePhase) * 0.1
                + Math.sin(time * 0.83 + idlePhase * 1.7) * 0.025
            : 0;
        const breathRate = restPose > 0.1 ? 1.05 : 1.65;
        const breath = Math.sin(time * breathRate + idlePhase);
        const idleWeight = 1 - actionWeight;

        group.rotation.y = rotationY + idleRotation;
        group.rotation.x = rotationX;
        pet.root.position.y = jump + actionJump - restPose * 0.16 + breath * 0.008 * idleWeight;
        pet.root.rotation.z = cleanPose * Math.sin(actionSeconds * 18) * 0.07;

        if (pet.body) {
            pet.body.scale.y = pet.body.userData.baseScaleY
                * (1 + breath * 0.012 * idleWeight - restPose * 0.08);
        }
        if (pet.bodyGroup) {
            const bodyPitch = action === 'feed'
                ? 0.1
                : action === 'clean'
                    ? -0.12
                    : action === 'rest'
                        ? 0.22
                        : action === 'play'
                            ? Math.sin(actionSeconds * 4.5 + idlePhase) * 0.09
                            : 0;
            pet.bodyGroup.rotation.x = bodyPitch * actionWeight + breath * 0.009 * idleWeight;
        }
        if (pet.head) {
            const headActionPitch = action === 'feed'
                ? (kind === 'bird' ? 0.38 : 0.3) + Math.sin(actionSeconds * 7.5 + idlePhase) * 0.07
                : action === 'clean'
                    ? 0.22 + Math.sin(actionSeconds * 6.5 + idlePhase) * 0.07
                    : action === 'rest'
                        ? 0.2
                        : action === 'play'
                            ? Math.sin(actionSeconds * 4.2 + idlePhase) * 0.14
                            : action === 'treat'
                                ? 0.25 + Math.sin(actionSeconds * 6 + idlePhase) * 0.06
                                : 0;
            const idleHeadPitch = Math.sin(time * 0.73 + idlePhase) * 0.022
                + Math.sin(time * 1.17 + idlePhase * 0.6) * 0.009;
            pet.head.rotation.x = idleHeadPitch * idleWeight + headActionPitch * actionWeight;
            pet.head.rotation.y = (Math.sin(time * 0.37 + idlePhase) * 0.045
                + Math.sin(time * 0.91 + idlePhase * 1.4) * 0.012) * idleWeight
                + (action === 'play' ? Math.sin(actionSeconds * 3.8 + idlePhase) * 0.1 : 0) * actionWeight;
            pet.head.rotation.z = Math.sin(time * 0.59 + idlePhase * 0.8) * 0.018 * idleWeight
                + (action === 'clean' ? Math.sin(actionSeconds * 6 + idlePhase) * 0.045 : 0) * actionWeight;
        }
        if (pet.tail) {
            const idleTailAmplitude = kind === 'dog' ? 0.2 : kind === 'cat' || kind === 'rabbit' ? 0.14 : 0.07;
            const idleTailY = idleTailAmplitude
                * (Math.sin(time * (kind === 'dog' ? 2.8 : 1.8) + idlePhase)
                    + Math.sin(time * 4.6 + idlePhase * 1.3) * 0.2);
            const actionTailY = action === 'play'
                ? Math.sin(actionSeconds * 7.5 + idlePhase) * 0.42
                : action === 'feed'
                    ? Math.sin(actionSeconds * 3 + idlePhase) * 0.16
                    : action === 'clean'
                        ? Math.sin(actionSeconds * 1.5 + idlePhase) * 0.08
                        : action === 'rest'
                            ? 0.025
                            : 0;
            pet.tail.rotation.y = idleTailY * idleWeight + actionTailY * actionWeight;
            pet.tail.rotation.z = Math.sin(time * 1.9 + idlePhase) * 0.055 * idleWeight
                + (action === 'play' ? Math.sin(actionSeconds * 5.2 + idlePhase) * 0.12 : 0) * actionWeight;
            pet.tail.rotation.x = Math.sin(time * 1.3 + idlePhase * 0.4) * 0.035 * idleWeight;
        }
        if (pet.legs) {
            pet.legs.forEach(({ group: leg, side, isFront }) => {
                let pose = 0;
                if (action === 'feed' && isFront) {
                    pose = kind === 'cat' ? -0.3 : -0.12;
                } else if (action === 'play') {
                    pose = Math.sin(actionSeconds * 5.2 + (isFront ? 0 : Math.PI) + idlePhase) * (isFront ? 0.28 : 0.16);
                } else if (action === 'clean' && isFront && side === 1) {
                    pose = -0.72 - Math.abs(Math.sin(actionSeconds * 6 + idlePhase)) * 0.2;
                } else if (action === 'rest') {
                    pose = isFront ? -0.72 : 0.42;
                }
                leg.rotation.x = pose * actionWeight;
            });
        }
        if (pet.ears) {
            pet.ears.forEach(({ group: ear, side, base }) => {
                const earPhase = (time + idlePhase * 0.3 + side * 0.5) % 7;
                const earFlick = Math.max(0, 1 - Math.abs(earPhase - 4.5) / 0.16);
                const idleEar = base + Math.sin(time * 1.1 + side + idlePhase) * 0.018
                    + earFlick * side * 0.13;
                const actionEar = action === 'play'
                    ? base + Math.sin(actionSeconds * 4.8 + side + idlePhase) * 0.1
                    : action === 'clean'
                        ? base + side * 0.04
                        : base;
                ear.rotation.z = idleEar * (1 - actionWeight) + actionEar * actionWeight;
            });
        }
        if (pet.eyes) {
            pet.eyes.forEach((eye) => {
                const blinkPhase = (time + idlePhase + eye.position.x * 0.2) % 5.2;
                const blinkAmount = Math.max(0, 1 - Math.abs(blinkPhase - 5) / 0.12);
                eye.scale.y = (1 - blinkAmount * 0.92) * (1 - restPose * 0.92 - cleanPose * 0.18);
            });
        }
        if (pet.wings) {
            pet.wings.forEach(({ group: wing, side }) => {
                const idleFlap = Math.sin(time * 1.45 + idlePhase + side * 0.2) * 0.025;
                const actionFlap = action === 'play'
                    ? Math.sin(actionSeconds * 8.5 + idlePhase) * 0.42
                    : action === 'clean' && side === 1
                        ? 0.16 + Math.sin(actionSeconds * 5 + idlePhase) * 0.05
                        : action === 'rest'
                            ? 0.015
                            : action === 'feed'
                                ? 0.08
                                : action === 'hatch'
                                    ? Math.sin(actionSeconds * 18) * 0.5
                                    : 0;
                wing.rotation.z = side * (0.08 + idleFlap * (1 - actionWeight) + actionFlap * actionWeight);
            });
        }
        if (pet.beak) {
            pet.beak.rotation.x = action === 'feed'
                    ? Math.sin(actionSeconds * 8 + idlePhase) * 0.2 * feedPose
                : action === 'clean'
                        ? Math.sin(actionSeconds * 6 + idlePhase) * 0.08 * cleanPose
                    : 0;
        }
        if (pet.jaw) {
            const chewing = action === 'feed'
                    ? Math.max(0, Math.sin(actionSeconds * 6.5 + idlePhase)) * 0.16 * feedPose
                    : action === 'play'
                        ? Math.max(0, Math.sin(actionSeconds * 3.2 + idlePhase)) * 0.12 * playPose
                        : 0;
            pet.jaw.visible = chewing > 0.025;
            pet.jaw.rotation.x = chewing * 0.55;
        }

        const feeding = action === 'feed' ? feedPose : 0;
        activityProps.bowl.visible = feeding > 0.015;
        activityProps.bowl.scale.setScalar(feeding);
        activityProps.food.forEach((piece) => {
            piece.scale.setScalar(Math.max(0.25, 1 - actionProgress * 0.65));
        });

        const playing = action === 'play' ? playPose : 0;
        activityProps.toy.visible = playing > 0.015;
        activityProps.toy.scale.setScalar(playing);
        if (kind === 'bird') {
            activityProps.toy.position.set(0.48 + Math.sin(actionSeconds * 6) * 0.08, 2.55 + Math.abs(Math.sin(actionSeconds * 7)) * 0.18, 0.72);
            activityProps.toy.rotation.z = Math.sin(actionSeconds * 6) * 0.34;
        } else {
            activityProps.toy.position.set(0.15 + Math.sin(actionSeconds * 5) * 0.48, 0.24 + Math.abs(Math.sin(actionSeconds * 6)) * 0.56, 1.72 + Math.cos(actionSeconds * 5) * 0.18);
            activityProps.toy.rotation.x = actionSeconds * 3;
            activityProps.toy.rotation.z = Math.sin(actionSeconds * 5) * 0.2;
        }

        const cleaning = action === 'clean' ? cleanPose : 0;
        if (pet.head) {
            const headPosition = new THREE.Vector3();
            pet.head.getWorldPosition(headPosition);
            group.worldToLocal(headPosition);
            [activityProps.bubbles, activityProps.drops].forEach((particles, particleType) => {
                particles.forEach((particle, index) => {
                    const phase = (actionSeconds * 0.75 + index / particles.length) % 1;
                    const opacity = cleaning * Math.sin(phase * Math.PI) * 0.82;
                    particle.visible = opacity > 0.015;
                    particle.position.set(
                        headPosition.x + Math.sin(time * 2.7 + index) * 0.28,
                        headPosition.y + (particleType === 0 ? -0.28 + phase * 0.82 : 0.8 - phase * 0.92),
                        headPosition.z + 0.14 + Math.cos(time * 2 + index) * 0.12,
                    );
                    particle.scale.setScalar((particleType === 0 ? 1 : 0.62) * (0.45 + Math.sin(phase * Math.PI) * 0.55));
                    particle.material.opacity = opacity;
                });
            });
        }

        memorial?.fireflies.forEach(({ light, center, phase }) => {
            light.position.set(
                center.x + Math.sin(time * 0.7 + phase) * 0.1,
                center.y + Math.sin(time * 1.2 + phase) * 0.08,
                center.z + Math.cos(time * 0.6 + phase) * 0.08,
            );
            light.material.opacity = 0.35 + (Math.sin(time * 1.7 + phase) + 1) * 0.25;
        });

        if (action === 'hatch' && hatchEgg !== null) {
            const hatchElapsed = Math.max(0, actionElapsed / 1000);
            const settle = 1 - Math.pow(1 - THREE.MathUtils.clamp(hatchElapsed / 0.6, 0, 1), 3);
            hatchEgg.root.visible = hatchElapsed < 6.2;
            hatchEgg.root.position.set(0, 1.5 - 0.35 * settle, -0.15);

            let wobble = 0;
            if (hatchElapsed > 0.6 && hatchElapsed < 3) {
                const intensity = (hatchElapsed - 0.6) / 2.4;
                wobble = Math.sin(hatchElapsed * 15)
                    * (0.02 + 0.13 * intensity)
                    * (0.55 + 0.45 * Math.sin(hatchElapsed * 3.1));
            }
            hatchEgg.root.rotation.set(wobble * 0.35, 0, wobble);

            const crackProgress = THREE.MathUtils.clamp((hatchElapsed - 1) / 1.9, 0, 1);
            hatchEgg.cracks.visible = hatchElapsed >= 1 && hatchElapsed < 3;
            hatchEgg.cracks.geometry.setDrawRange(
                0,
                Math.floor(crackProgress * hatchEgg.crackSegmentCount) * 2,
            );

            if (hatchElapsed >= 3) {
                const capProgress = THREE.MathUtils.clamp((hatchElapsed - 3) / 0.9, 0, 1);
                const capEase = 1 - Math.pow(1 - capProgress, 3);
                hatchEgg.cap.position.set(
                    1.6 * capEase,
                    -0.78 * capEase + 2 * Math.sin(Math.PI * capProgress),
                    0.9 * capEase,
                );
                hatchEgg.cap.rotation.set(1.9 * capEase, 0.4 * capEase, 0.3 * capEase);
            }

            pet.root.visible = hatchElapsed >= 3;
            if (hatchElapsed >= 3 && hatchElapsed < 6.2) {
                const emergeProgress = THREE.MathUtils.clamp((hatchElapsed - 3) / 2.2, 0, 1);
                const emergeEase = 1 - Math.pow(1 - emergeProgress, 3);
                const finalProgress = THREE.MathUtils.clamp((hatchElapsed - 5.2) / 1, 0, 1);
                const finalEase = 1 - Math.pow(1 - finalProgress, 3);
                const hopProgress = ((hatchElapsed - 5.2) % 0.5) / 0.5;
                const hop = hatchElapsed >= 5.2 ? Math.sin(Math.PI * hopProgress) * 0.25 : 0;
                const scale = hatchElapsed < 5.2 ? 0.08 + 0.68 * emergeEase : 0.76 + 0.24 * finalEase;
                const height = hatchElapsed < 5.2 ? 0.1 + Math.sin(Math.PI * emergeProgress) * 0.45 : 0.05 + hop;

                pet.root.scale.setScalar(scale);
                pet.root.position.set(0, height, hatchElapsed < 5.2 ? 0.1 + 0.55 * emergeEase : 0.65 * (1 - finalEase));
            }

            if (hatchElapsed >= 6.2) {
                hatchEgg.root.visible = false;
                pet.root.visible = true;
                pet.root.scale.setScalar(1);
                pet.root.position.set(0, 0, 0);

                if (!hatchCompleted) {
                    hatchCompleted = true;
                    if (hatchTitle) {
                        hatchTitle.textContent = `Meet ${species}!`;
                    }
                    if (hatchMessage) {
                        hatchMessage.textContent = `Your ${species} is ready for its next adventure. Keep their needs balanced as time passes.`;
                    }
                }
            }
        }

        shadow.scale.setScalar(1 - (jump + actionJump) * 0.12);
        renderer.render(scene, camera);
    }

    renderer.setAnimationLoop(animate);
    viewer.classList.add('is-ready');

    return {
        setAction(nextAction) {
            if (isDeceased) {
                return;
            }

            action = nextAction;
            actionStartedAt = performance.now();
            if (action === 'hatch') {
                startHatchSequence();
            } else {
                if (hatchEgg !== null) {
                    hatchEgg.root.visible = false;
                }
                pet.root.visible = true;
                pet.root.position.set(0, 0, 0);
                pet.root.scale.setScalar(1);
            }

            if (active) {
                renderer.setAnimationLoop(animate);
            }
        },
        setActive(isActive) {
            active = isActive;
            renderer.setAnimationLoop(isActive ? animate : null);
            if (!isActive) {
                renderer.render(scene, camera);
            }
        },
        dispose() {
            resizeObserver.disconnect();
            renderer.setAnimationLoop(null);
            renderer.dispose();
            if (memorial !== null) {
                memorial.plaqueTexture.dispose();
                memorialTextures.delete(memorial.plaqueTexture);
            }
            scene.traverse((object) => {
                if (object.geometry) {
                    object.geometry.dispose();
                }
                if (object.material) {
                    const materials = Array.isArray(object.material) ? object.material : [object.material];
                    materials.forEach((item) => item.dispose());
                }
            });
        },
    };
}

function createEggViewer(viewer) {
    const canvas = viewer.querySelector('[data-egg-canvas]');
    const context = canvas.getContext('webgl2', { alpha: true, antialias: true });

    if (context === null) {
        console.warn('WebGL 2 is unavailable. The 3D egg cannot be displayed in this browser.');
        viewer.querySelector('[data-egg-unavailable]').hidden = false;

        return null;
    }

    const renderer = new THREE.WebGLRenderer({ canvas, context, alpha: true, antialias: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.75));
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.1;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(36, 1, 0.1, 100);
    camera.position.set(0, 2.8, 6.8);
    camera.lookAt(0, 1.25, 0);

    scene.add(new THREE.HemisphereLight(0xfff7eb, 0x858d76, 2.1));
    const sunlight = new THREE.DirectionalLight(0xffffff, 2.1);
    sunlight.position.set(3.5, 6, 4.5);
    scene.add(sunlight);
    const fillLight = new THREE.DirectionalLight(0xffd8c0, 0.8);
    fillLight.position.set(-4, 3, 1);
    scene.add(fillLight);

    const floor = new THREE.Mesh(
        new THREE.CircleGeometry(3.2, 64),
        new THREE.MeshStandardMaterial({ color: 0xe6e1d8, roughness: 1 }),
    );
    floor.rotation.x = -Math.PI / 2;
    floor.position.y = -0.02;
    scene.add(floor);

    const shadow = new THREE.Mesh(
        new THREE.CircleGeometry(0.82, 48),
        new THREE.MeshBasicMaterial({ color: 0x6b6558, transparent: true, opacity: 0.24 }),
    );
    shadow.rotation.x = -Math.PI / 2;
    shadow.position.y = 0.005;
    scene.add(shadow);

    const egg = buildHatchingEgg(scene, viewer.dataset.eggColor);
    egg.root.position.y = 1.17;
    egg.cracks.visible = false;
    let active = true;
    let dragging = false;
    let startX = 0;
    let startY = 0;
    let moved = 0;
    let rotationY = -0.2;
    let rotationX = -0.06;
    let tapAt = -1;
    const message = viewer.querySelector('[data-egg-message]');

    function resize() {
        const { width, height } = viewer.getBoundingClientRect();
        if (width < 1 || height < 1) {
            return;
        }

        renderer.setSize(width, height, false);
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
    }

    const resizeObserver = new ResizeObserver(resize);
    resizeObserver.observe(viewer);
    resize();

    canvas.addEventListener('pointerdown', (event) => {
        dragging = true;
        startX = event.clientX;
        startY = event.clientY;
        moved = 0;
        canvas.setPointerCapture(event.pointerId);
        canvas.classList.add('is-dragging');
        event.preventDefault();
    });

    canvas.addEventListener('pointermove', (event) => {
        if (!dragging) {
            return;
        }

        const deltaX = event.clientX - startX;
        const deltaY = event.clientY - startY;
        moved += Math.abs(deltaX) + Math.abs(deltaY);
        rotationY += deltaX * 0.009;
        rotationX = THREE.MathUtils.clamp(rotationX + deltaY * 0.004, -0.4, 0.4);
        startX = event.clientX;
        startY = event.clientY;
    });

    const stopDragging = () => {
        if (dragging && moved < 7) {
            tapAt = performance.now();
            message.textContent = `${viewer.dataset.eggName} wiggles softly. It knows you are here!`;
        }

        dragging = false;
        canvas.classList.remove('is-dragging');
    };

    canvas.addEventListener('pointerup', stopDragging);
    canvas.addEventListener('pointercancel', stopDragging);
    canvas.addEventListener('lostpointercapture', stopDragging);

    function animate(now) {
        if (!active || document.hidden) {
            return;
        }

        const time = now / 1000;
        const tapElapsed = (now - tapAt) / 1000;
        const wiggle = tapElapsed >= 0 && tapElapsed < 0.72
            ? Math.sin(tapElapsed * Math.PI * 5) * (1 - tapElapsed / 0.72) * 0.2
            : 0;

        egg.root.position.y = 1.17 + Math.sin(time * 1.4) * 0.045;
        egg.root.rotation.set(
            rotationX + wiggle * 0.3,
            rotationY + Math.sin(time * 0.28) * 0.08,
            wiggle,
        );
        shadow.scale.setScalar(1 - Math.abs(Math.sin(time * 1.4)) * 0.06);
        renderer.render(scene, camera);
    }

    renderer.setAnimationLoop(animate);
    viewer.classList.add('is-ready');

    return {
        setActive(isActive) {
            active = isActive;
            renderer.setAnimationLoop(isActive ? animate : null);
            if (!isActive) {
                renderer.render(scene, camera);
            }
        },
        dispose() {
            resizeObserver.disconnect();
            renderer.setAnimationLoop(null);
            renderer.dispose();
            scene.traverse((object) => {
                if (object.geometry) {
                    object.geometry.dispose();
                }
                if (object.material) {
                    const materials = Array.isArray(object.material) ? object.material : [object.material];
                    materials.forEach((item) => item.dispose());
                }
            });
        },
    };
}

const viewers = new Map();
const observedViewers = new WeakSet();
const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        const viewer = entry.target;
        let instance = viewers.get(viewer);

        if (entry.isIntersecting && instance === undefined) {
            instance = createViewer(viewer);
            if (instance !== null) {
                viewers.set(viewer, instance);
            }
        } else if (instance !== undefined) {
            instance.setActive(entry.isIntersecting);
        }
    });
}, { rootMargin: '100px' });

const eggViewers = new Map();
const observedEggViewers = new WeakSet();
const eggObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        const viewer = entry.target;
        let instance = eggViewers.get(viewer);

        if (entry.isIntersecting && instance === undefined) {
            instance = createEggViewer(viewer);
            if (instance !== null) {
                eggViewers.set(viewer, instance);
            }
        } else if (instance !== undefined) {
            instance.setActive(entry.isIntersecting);
        }
    });
}, { rootMargin: '100px' });

export function refreshPetViewers(root = document) {
    viewers.forEach((instance, viewer) => {
        if (!viewer.isConnected) {
            observer.unobserve(viewer);
            instance.dispose();
            viewers.delete(viewer);
        }
    });

    root.querySelectorAll('[data-pet-viewer]').forEach((viewer) => {
        viewers.get(viewer)?.setAction(viewer.dataset.petAction || '');

        if (!observedViewers.has(viewer)) {
            observedViewers.add(viewer);
            observer.observe(viewer);
        }
    });
}

export function refreshEggViewers(root = document) {
    eggViewers.forEach((instance, viewer) => {
        if (!viewer.isConnected) {
            eggObserver.unobserve(viewer);
            instance.dispose();
            eggViewers.delete(viewer);
        }
    });

    root.querySelectorAll('[data-egg-viewer]').forEach((viewer) => {
        if (!observedEggViewers.has(viewer)) {
            observedEggViewers.add(viewer);
            eggObserver.observe(viewer);
        }
    });
}

refreshPetViewers();
refreshEggViewers();

window.addEventListener('pagehide', () => {
    observer.disconnect();
    viewers.forEach((viewer) => viewer.dispose());
    viewers.clear();
    eggObserver.disconnect();
    eggViewers.forEach((viewer) => viewer.dispose());
    eggViewers.clear();
    coatTextures.forEach((texture) => texture.dispose());
    coatTextures.clear();
    memorialTextures.forEach((texture) => texture.dispose());
    memorialTextures.clear();
}, { once: true });
