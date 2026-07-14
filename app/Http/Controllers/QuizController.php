<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Lesson;

class QuizController extends Controller
{
    public function renderQuizPage($subject, $index, $lesson, $all)
    {
        $points = $lesson['points'] ?? [];
        if (empty($points)) {
            $points = [$lesson['desc'] ?? ''];
        }

        // Pad points to exactly 15 elements to ensure consistency and a robust distractor pool from the same lesson
        $requiredPoints = 15;
        $last = end($points) ?: 'This lesson explores interactive AR structures.';
        while (count($points) < $requiredPoints) {
            $points[] = $last;
        }

        // Generate 5 questions from the current lesson's 15 points
        $questions = $this->generateQuizQuestionsFromPointsList($lesson['title'], $points);

        return view('quiz.show', [
            'subject' => $subject,
            'index' => $index,
            'lessonTitle' => $lesson['title'],
            'questions' => $questions,
            'isStatic' => true
        ]);
    }

    public function showCourseQuiz(Course $course, Lesson $lesson)
    {
        abort_if($lesson->course_id !== $course->id, 404);

        // Reconstruct a temporary list of points to generate dynamically from lesson content
        // to strictly satisfy "all questions and answers must be strictly inside the key learning points".
        $lessonPoints = array_filter(array_map('trim', preg_split('/[\n\r.]+/', $lesson->content)));
        if (empty($lessonPoints)) {
            $lessonPoints = [$lesson->summary ?? 'This lesson explores interactive AR structures.'];
        }

        // Pad points to exactly 15 elements to ensure consistency and a robust distractor pool from the same lesson
        $requiredPoints = 15;
        $last = end($lessonPoints) ?: 'This lesson explores interactive AR structures.';
        while (count($lessonPoints) < $requiredPoints) {
            $lessonPoints[] = $last;
        }

        // Generate using the unified points generator
        $questions = $this->generateQuizQuestionsFromPointsList($lesson->title, $lessonPoints);

        return view('quiz.show', [
            'course' => $course,
            'lesson' => $lesson,
            'lessonTitle' => $lesson->title,
            'questions' => $questions,
            'isStatic' => false
        ]);
    }

    private function generateStaticQuiz($subject, $index, $lesson)
    {
        $facts = $lesson['facts'] ?? [];
        if (empty($facts)) {
            $facts = ["This lesson explores interactive AR structures.", "Visual representation assists in learning.", "Educational models elevate core concepts.", "Augmented reality overlays simplify complex ideas.", "Hands-on virtual labs verify theories."];
        }

        // Get distractors from other lessons in the same subject
        $distractorsPool = $this->getSubjectDistractorsPool($subject, $index);

        $questions = [];
        foreach ($facts as $qIdx => $fact) {
            // Refine question statement based on subject/fact keywords
            $questionText = "Which of the following is a key scientific fact regarding " . $lesson['title'] . "?";
            if (stripos($fact, 'Newton') !== false || stripos($fact, 'inertia') !== false) {
                $questionText = "How is Newtonian motion or inertia characterized in relation to forces?";
            } elseif (stripos($fact, 'Gravity') !== false || stripos($fact, 'orbital') !== false) {
                $questionText = "What is a central principle of gravity and planetary orbits?";
            } elseif (stripos($fact, 'Heart') !== false || stripos($fact, 'chamber') !== false) {
                $questionText = "What anatomical property describes the structure of the human heart?";
            } elseif (stripos($fact, 'DNA') !== false) {
                $questionText = "Which of the following is true about DNA and the genetic code?";
            } elseif (stripos($fact, 'Photosynthesis') !== false) {
                $questionText = "How is the biological process of photosynthesis defined?";
            } elseif (stripos($fact, 'circuit') !== false || stripos($fact, 'voltage') !== false) {
                $questionText = "What is a key rule regarding electric circuits and currents?";
            }

            // Draw 3 unique distractors
            shuffle($distractorsPool);
            $distractors = [];
            foreach ($distractorsPool as $d) {
                if ($d !== $fact && !in_array($d, $distractors)) {
                    $distractors[] = $d;
                    if (count($distractors) === 3) break;
                }
            }

            // Pad distractors if needed
            while (count($distractors) < 3) {
                $distractors[] = "Visual models help students identify these structures interactively.";
            }

            $options = array_merge([$fact], $distractors);
            shuffle($options);
            $correctIndex = array_search($fact, $options);

            $questions[] = [
                'question' => $questionText,
                'options' => $options,
                'answer' => $correctIndex
            ];
        }

        return $questions;
    }

    private function generateQuizFromPoints($subject, $lessonTitle, $points)
    {
        $selectedPoints = array_slice($points, 0, 5);
        while (count($selectedPoints) < 5) {
            $selectedPoints[] = "AR technology enables detailed structural interactions.";
        }

        $distractorsPool = $this->getSubjectDistractorsPool($subject, 0);

        $questions = [];
        foreach ($selectedPoints as $point) {
            $questionText = "Identify the correct scientific detail regarding " . $lessonTitle . ":";

            shuffle($distractorsPool);
            $distractors = [];
            foreach ($distractorsPool as $d) {
                if ($d !== $point && !in_array($d, $distractors)) {
                    $distractors[] = $d;
                    if (count($distractors) === 3) break;
                }
            }
            while (count($distractors) < 3) {
                $distractors[] = "Visual overlays assist students in conceptual verification.";
            }

            $options = array_merge([$point], $distractors);
            shuffle($options);
            $correctIndex = array_search($point, $options);

            $questions[] = [
                'question' => $questionText,
                'options' => $options,
                'answer' => $correctIndex
            ];
        }

        return $questions;
    }

    private function getSubjectDistractorsPool($subject, $excludeIndex)
    {
        $all = $this->getStaticLessonsData($subject);
        $pool = [];
        foreach ($all as $idx => $lesson) {
            if ($idx !== ($excludeIndex - 1)) {
                $pool = array_merge($pool, $lesson['facts'] ?? []);
            }
        }

        // Generic fallback facts
        if (count($pool) < 10) {
            $pool = array_merge($pool, [
                "Water molecules consist of oxygen and hydrogen bonded covalently.",
                "Velocity measures speed in a specified direction.",
                "Mitochondria generate most of the chemical energy needed to power cells.",
                "Planetary orbits are elliptical rather than perfectly circular.",
                "Electric conductors permit electrons to flow freely through them.",
                "Telescopes collect and focus light to view distant celestial bodies.",
                "Chemical reactions transform reactants into unique final products.",
                "The human skeletal system contains 206 distinct bones.",
                "Photosynthesis releases oxygen as a natural byproduct.",
                "Matrices can represent linear mathematical transformations in spaces."
            ]);
        }

        return $pool;
    }

    private function getStaticLessonsData($subject)
    {
        $staticLessons = [
            'physics' => [
                [
                    'title' => 'Laws of Motion',
                    'facts' => [
                        "Newton's First Law states that objects resist changes to their state of motion, known as inertia.",
                        "Force is directly proportional to mass times acceleration (F=ma) under the Second Law.",
                        "Newton's Third Law states that every action forces an equal and opposite reaction.",
                        "Frictional forces oppose relative motion between two contacting surfaces.",
                        "Balanced forces produce zero net acceleration, keeping objects at stable speed."
                    ]
                ],
                [
                    'title' => 'Gravitational Force',
                    'facts' => [
                        "Gravitational force is an attractive force acting between any two bodies with mass.",
                        "Gravitational pull increases with higher mass and decreases with greater distance.",
                        "Planetary orbits are governed by a continuous balance of gravity and centripetal velocity.",
                        "Ocean tides on Earth are primarily driven by the Moon's gravitational pull.",
                        "Weight represents the local gravitational force acting upon an object's mass."
                    ]
                ],
                [
                    'title' => 'Electromagnetic Fields',
                    'facts' => [
                        "Electric currents flowing through conductors induce surrounding magnetic fields.",
                        "Magnetic field lines exit the North pole and enter the South pole of a magnet.",
                        "Opposite magnetic poles attract each other, whereas identical poles repel.",
                        "Electromagnets act as temporary magnets active only while current is flowing.",
                        "Earth's magnetic field acts as a protective shield deflecting harmful solar radiation."
                    ]
                ],
                [
                    'title' => 'Electric Circuit Simulation',
                    'facts' => [
                        "Electric current flows only when a complete, closed conductive loop exists.",
                        "Insulating materials possess high electrical resistance and block current flow.",
                        "Series circuits have only one path, meaning a single break stops all current.",
                        "Parallel circuits contain multiple branches, allowing separate paths for currents.",
                        "Ohm's Law states that current equals voltage divided by electrical resistance."
                    ]
                ],
                [
                    'title' => 'Reflection and Refraction',
                    'facts' => [
                        "Reflection occurs when light rays bounce off a boundary surface.",
                        "The law of reflection dictates that the angle of incidence equals the angle of reflection.",
                        "Refraction is the bending of light as it transitions between mediums of different densities.",
                        "Convex lenses focus parallel incoming light rays to a singular focal point.",
                        "Prisms refract white light, splitting it into a spectrum of constituent colors."
                    ]
                ],
                [
                    'title' => 'Human Eye Visualization',
                    'facts' => [
                        "The cornea acts as a protective outer window bending incoming light rays.",
                        "The iris acts as a muscular diaphragm regulating the amount of light entering the pupil.",
                        "The retina contains photoreceptor rod and cone cells detecting light and colors.",
                        "Nearsightedness (myopia) is corrected using concave lenses to diverge light.",
                        "The optic nerve transmits converted electrical signals directly to the brain."
                    ]
                ],
                [
                    'title' => 'Wave Motion',
                    'facts' => [
                        "Waves transfer energy through a medium without transferring physical matter.",
                        "Transverse waves vibrate perpendicular to the direction of wave travel.",
                        "Longitudinal waves vibrate parallel to the direction of wave travel.",
                        "Wavelength is the physical distance between consecutive crests of a wave.",
                        "Wave amplitude determines the total energy carried by the wave."
                    ]
                ],
                [
                    'title' => 'Sound Propagation',
                    'facts' => [
                        "Sound waves are longitudinal mechanical waves requiring a physical medium.",
                        "Sound travels fastest through solids due to tightly packed molecular bounds.",
                        "A vacuum cannot propagate sound because there are no particles to vibrate.",
                        "Sound frequency determines pitch, whereas wave amplitude determines loudness.",
                        "Echoes represent reflected sound waves bouncing back from hard boundaries."
                    ]
                ],
                [
                    'title' => 'Nuclear Energy',
                    'facts' => [
                        "Nuclear fission splits heavy atomic nuclei to release immense heat energy.",
                        "Nuclear fusion occurs when light nuclei combine under extreme heat to form helium.",
                        "Uranium-235 is the primary fissionable isotope utilized in nuclear power reactors.",
                        "Control rods absorb free neutrons to regulate the rate of chain reactions.",
                        "Radioactive nuclear waste requires deep geological storage to decay safely."
                    ]
                ],
                [
                    'title' => 'Thermodynamics',
                    'facts' => [
                        "Heat naturally flows from bodies of higher temperature to lower temperature.",
                        "The First Law of Thermodynamics is the conservation of energy principle.",
                        "Entropy measures the level of molecular disorder within a thermodynamic system.",
                        "Absolute zero represents the theoretical temperature where molecular motion ceases.",
                        "Convection transfers heat through the actual bulk movement of heated fluids."
                    ]
                ],
                [
                    'title' => 'Projectile Motion',
                    'facts' => [
                        "Projectiles follow a curved, parabolic trajectory under the constant influence of gravity.",
                        "Horizontal velocity of a projectile remains constant if air resistance is ignored.",
                        "Vertical velocity changes by 9.8 m/s² due to acceleration from gravity.",
                        "A launch angle of 45 degrees yields the maximum horizontal range on flat ground.",
                        "The horizontal and vertical components of projectile motion are independent."
                    ]
                ],
                [
                    'title' => 'Quantum Physics Basics',
                    'facts' => [
                        "Quantum physics studies the behavior of energy and matter at atomic scales.",
                        "Light demonstrates wave-particle duality, acting as both wave and photon packets.",
                        "Quantum states represent probabilities rather than fixed deterministic locations.",
                        "Heisenberg's Uncertainty Principle prevents simultaneous absolute measurement of position and momentum.",
                        "Quantum entanglement couples particles such that states correlate instantly over distances."
                    ]
                ]
            ],
            'chemistry' => [
                [
                    'title' => 'Atomic Structure Visualization',
                    'facts' => [
                        "Protons carry a positive charge and reside in the central atomic nucleus.",
                        "Neutrons have zero charge and contribute to the atom's stability and mass.",
                        "Electrons possess a negative charge and orbit in discrete energy levels.",
                        "The atomic number represents the precise count of protons in the nucleus.",
                        "Isotopes are atoms of the same element with varying counts of neutrons."
                    ]
                ],
                [
                    'title' => 'Periodic Table Interactive AR',
                    'facts' => [
                        "The periodic table arranges chemical elements by increasing atomic number.",
                        "Horizontal rows are called periods, showing the count of electron shells.",
                        "Vertical columns are groups, sharing identical valence electron structures.",
                        "Noble gases are chemically inert because their outer shells are fully filled.",
                        "Alkali metals are highly reactive because they have a single outer valence electron."
                    ]
                ],
                [
                    'title' => 'Chemical Bonding Simulation',
                    'facts' => [
                        "Ionic bonds form through the complete transfer of valence electrons between atoms.",
                        "Covalent bonds arise from the mutual sharing of electron pairs between atoms.",
                        "Atoms bond to achieve stable outer octets resembling noble gas configurations.",
                        "Sodium chloride represents a crystalline structure held by strong ionic bonds.",
                        "Water molecules feature covalent polar bonds because oxygen attracts electrons stronger."
                    ]
                ],
                [
                    'title' => 'Molecule Structure Explorer',
                    'facts' => [
                        "Molecules represent stable groups of two or more chemically bonded atoms.",
                        "Molecular geometry is dictated by the repulsion of electron pairs around atoms.",
                        "Water molecules have a bent shape due to two pairs of non-bonding electrons.",
                        "Methane (CH4) exhibits a symmetrical, nonpolar tetrahedral geometry.",
                        "Polar molecules possess asymmetrical charges, forming attractive intermolecular bonds."
                    ]
                ],
                [
                    'title' => 'Acids and Bases Reactions',
                    'facts' => [
                        "Acids release active hydrogen ions (H+) when dissolved in water solutions.",
                        "Bases yield hydroxide ions (OH-) and feel slippery or soapy to touch.",
                        "The logarithmic pH scale measures the relative concentration of hydrogen ions.",
                        "Neutral solutions like pure water express a stable pH value of exactly 7.",
                        "Neutralization reactions combine acids and bases to yield neutral water and salt."
                    ]
                ],
                [
                    'title' => 'States of Matter Demonstration',
                    'facts' => [
                        "Solid particles are locked in tightly packed, vibrating lattice frameworks.",
                        "Liquid molecules are close but possess enough kinetic energy to slide past.",
                        "Gas particles are highly separated and move rapidly to fill containers.",
                        "Matter changes state through the addition or removal of thermal kinetic energy.",
                        "Sublimation occurs when a solid transitions directly into gas, bypassing liquids."
                    ]
                ],
                [
                    'title' => 'Electrolysis Process',
                    'facts' => [
                        "Electrolysis uses direct electric currents to drive non-spontaneous reactions.",
                        "The cathode is the negative electrode attracting positive cations for reduction.",
                        "The anode is the positive electrode where negative anions release electrons.",
                        "Water electrolysis decomposes molecules into pure hydrogen and oxygen gases.",
                        "Electroplating coats conducting objects with thin protective layers of target metals."
                    ]
                ],
                [
                    'title' => 'Chemical Reaction Laboratory',
                    'facts' => [
                        "Chemical reactions rearrange atoms without creating or destroying matter.",
                        "Exothermic reactions release thermal energy, increasing temperature of surroundings.",
                        "Endothermic reactions absorb heat, decreasing temperature of surroundings.",
                        "Catalysts accelerate chemical reactions without being consumed in the process.",
                        "Balanced chemical equations maintain atomic conservation on both sides."
                    ]
                ],
                [
                    'title' => 'Carbon and Its Compounds',
                    'facts' => [
                        "Carbon possesses four valence electrons, permitting it to form stable covalent chains.",
                        "Hydrocarbons are organic compounds composed strictly of carbon and hydrogen.",
                        "Diamond and graphite represent different structural allotropes of pure carbon.",
                        "Isomers are compounds sharing the same chemical formula but different structural configurations.",
                        "Carbon dioxide is critical to the natural cycles of photosynthesis and respiration."
                    ]
                ],
                [
                    'title' => 'Crystal Structure Visualization',
                    'facts' => [
                        "Crystals feature highly ordered, repeating 3D spatial grids called lattices.",
                        "Unit cells represent the smallest repeating geometric units of a crystal.",
                        "Crystalline solids exhibit sharp melting points due to uniform bond lengths.",
                        "Amorphous solids lack regular repeating internal structural arrangements.",
                        "Symmetry inside crystal lattices dictates how materials cleavage or refract light."
                    ]
                ],
                [
                    'title' => 'Water Purification Process',
                    'facts' => [
                        "Filtration removes insoluble suspended solid particles from contaminated water.",
                        "Coagulation aggregates fine dirt particles into larger clumps called flocs.",
                        "Chlorination disinfects water by eliminating active pathogenic microorganisms.",
                        "Distillation yields high-purity water through evaporation followed by condensation.",
                        "Reverse osmosis forces water through semipermeable membranes to filter salts."
                    ]
                ],
                [
                    'title' => 'DNA & Biochemical Molecules',
                    'facts' => [
                        "Biochemical molecules include carbohydrates, proteins, lipids, and nucleic acids.",
                        "Proteins are polymers constructed from folding chains of amino acids.",
                        "Carbohydrates represent the primary molecular source of immediate cellular energy.",
                        "Lipids are hydrophobic molecules utilized for long-term energy storage.",
                        "Enzymes are specialized biochemical catalysts accelerating metabolism in cells."
                    ]
                ]
            ],
            'biology' => [
                [
                    'title' => 'Human Heart Anatomy',
                    'facts' => [
                        "The human heart features four muscular chambers pumping blood continuously.",
                        "Atria are the top receiving chambers, while ventricles are pumping chambers.",
                        "The right side pumps oxygen-poor blood directly to the lungs.",
                        "The left side pumps oxygen-rich blood through the aorta to the body.",
                        "One-way heart valves prevent any backward regurgitation of moving blood."
                    ]
                ],
                [
                    'title' => 'Human Digestive System',
                    'facts' => [
                        "Digestion begins mechanically by chewing and chemically by salivary amylase.",
                        "The muscular esophagus moves food via involuntary wave-like contractions called peristalsis.",
                        "The stomach utilizes highly acidic gastric juice to break down proteins.",
                        "The small intestine represents the principal site for nutrient absorption.",
                        "The large intestine absorbs remaining water and compacts indigestible wastes."
                    ]
                ],
                [
                    'title' => 'Human Respiratory System',
                    'facts' => [
                        "Air passes through the nasal cavity, trachea, and bronchi to the lungs.",
                        "Alveoli are microscopic air sacs where gas exchange occurs with capillaries.",
                        "Oxygen diffuses into red blood cells, while carbon dioxide diffuses out.",
                        "The diaphragm is a skeletal muscle contracting downward to trigger inhalation.",
                        "Mucus and microscopic cilia filter dust and pathogens from breathing pathways."
                    ]
                ],
                [
                    'title' => 'Human Brain Structure',
                    'facts' => [
                        "The cerebrum is the largest region, controlling reasoning, sensory processing, and speech.",
                        "The cerebellum regulates posture, fine motor control, and body balance.",
                        "The brainstem governs basic autonomic survival functions like breathing and heartbeat.",
                        "Neurons are nerve cells transmitting rapid electrical signals called action potentials.",
                        "The protective skull and surrounding cerebrospinal fluid cushion the brain."
                    ]
                ],
                [
                    'title' => 'Human Skeletal System',
                    'facts' => [
                        "The adult human skeleton is constructed of 206 rigid bones.",
                        "Bones protect vital organs and store essential minerals like calcium.",
                        "Red and white blood cells are synthesized inside bone marrow.",
                        "Ligaments connect bones to bones, whereas tendons connect muscles to bones.",
                        "Synovial joints are lubricated cavities allowing frictionless skeletal motion."
                    ]
                ],
                [
                    'title' => 'Human Nervous System',
                    'facts' => [
                        "The central nervous system consists of the brain and spinal cord.",
                        "The peripheral nervous system connects nerves to sensory organs and muscles.",
                        "Synapses are junctions where neurotransmitters carry signals between neurons.",
                        "Sensory neurons send signals to the brain; motor neurons execute commands.",
                        "Reflex actions bypass conscious brain processing, loop-routing through the spinal cord."
                    ]
                ],
                [
                    'title' => 'Photosynthesis Process',
                    'facts' => [
                        "Photosynthesis transforms light energy into chemical energy inside plant chloroplasts.",
                        "Chlorophyll pigments absorb red and blue wavelengths, reflecting green light.",
                        "Water and carbon dioxide serve as primary reactants for the reaction.",
                        "Glucose is produced as chemical food, and oxygen is released.",
                        "Stomata are adjustable leaf pores letting gases enter and escape."
                    ]
                ],
                [
                    'title' => 'Plant Cell Structure',
                    'facts' => [
                        "Plant cells possess rigid cellulose cell walls providing structural support.",
                        "Chloroplasts contain chlorophyll structures and host all photosynthesis stages.",
                        "A large central vacuole stores water and maintains cellular turgor pressure.",
                        "Plasmodesmata are microscopic cell wall channels allowing intercellular transport.",
                        "The cell membrane sits underneath the wall, regulating substance passage."
                    ]
                ],
                [
                    'title' => 'Animal Cell Structure',
                    'facts' => [
                        "Animal cells lack rigid cell walls, allowing flexible, varied shapes.",
                        "The nucleus contains genetic chromatin and regulates all cell activities.",
                        "Mitochondria are the powerhouses, generating cellular ATP energy via respiration.",
                        "Lysosomes contain acidic digestive enzymes to decompose cellular waste.",
                        "Ribosomes synthesize proteins based on active genetic mRNA templates."
                    ]
                ],
                [
                    'title' => 'Parts of a Flower',
                    'facts' => [
                        "The stamen represents the male reproductive organ, producing pollen grains.",
                        "The pistil is the female reproductive organ, housing ovaries and ovules.",
                        "Brightly colored petals attract animal pollinators like bees.",
                        "Sepals protect developing floral buds before they fully bloom.",
                        "Fertilization occurs when pollen tubes descend to fuse with ovules."
                    ]
                ],
                [
                    'title' => 'Seed Germination Process',
                    'facts' => [
                        "Germination is the process where a dormant seed sprouts into a seedling.",
                        "Water absorption, called imbibition, activates metabolic enzymes within seeds.",
                        "The embryonic root, or radicle, emerges first to anchor the seedling.",
                        "Seed leaves, or cotyledons, provide early nutrition before photosynthesis starts.",
                        "Germination requires optimal temperature, moisture, and oxygen conditions."
                    ]
                ],
                [
                    'title' => 'DNA Double Helix Structure',
                    'facts' => [
                        "DNA is a double-stranded helix storing primary genetic instructions.",
                        "The helical sides are sugar-phosphate backbones held by covalent bonds.",
                        "Nitrogenous bases pair specifically: Adenine with Thymine, Cytosine with Guanine.",
                        "Hydrogen bonds connect base pairs, stabilizing the double helix.",
                        "The specific sequence of nucleotide bases encodes genetic biological traits."
                    ]
                ]
            ],
            'astronomy' => [
                [
                    'title' => 'Solar System 3D Map',
                    'facts' => [
                        "The Sun contains over 99.8% of the total mass of the Solar System.",
                        "Terrestrial rocky planets orbit close to the Sun, gaseous giants orbit further.",
                        "The asteroid belt resides in the gap between Mars and Jupiter.",
                        "Planets orbit the Sun along flat planes in the same direction.",
                        "Gravity governs all orbital velocities and planetary positions."
                    ]
                ],
                [
                    'title' => 'Moon Phases Simulator',
                    'facts' => [
                        "Moon phases arise from changing angles of sunlight hitting the Moon's face.",
                        "The Moon is tidally locked to Earth, showing only one hemisphere.",
                        "Waxing phases describe growing illuminated sections; waning describes shrinking.",
                        "A full moon occurs when the Moon sits opposite the Sun relative to Earth.",
                        "A complete lunar cycle (synodic month) takes roughly 29.5 days."
                    ]
                ],
                [
                    'title' => 'Stars & Constellations',
                    'facts' => [
                        "Stars are massive plasma spheres powered by internal nuclear fusion.",
                        "Constellations are arbitrary geometric star patterns mapped across the night sky.",
                        "Apparent brightness depends on both a star's actual output and distance.",
                        "The North Star (Polaris) sits aligned near Earth's northern rotational axis.",
                        "Stars appear to slowly shift positions overnight due to Earth's rotation."
                    ]
                ],
                [
                    'title' => 'Life Cycle of a Star',
                    'facts' => [
                        "Stars are born inside cold, dense gas clouds called nebulae.",
                        "Main sequence stars fuse hydrogen into helium in their cores.",
                        "Massive stars end their lives in cataclysmic supernova explosions.",
                        "Low-mass stars shed outer shells, leaving dense white dwarf cores.",
                        "Supermassive stellar remnants collapse into neutron stars or black holes."
                    ]
                ],
                [
                    'title' => 'Galaxies & Nebulae',
                    'facts' => [
                        "Galaxies are colossal systems containing billions of gravity-bound stars.",
                        "Galaxies are classified into spiral, elliptical, and irregular shapes.",
                        "The Milky Way represents a barred spiral galaxy hosting our Sun.",
                        "Nebulae are giant interstellar clouds of dust and hydrogen gas.",
                        "Nebulae serve as active stellar nurseries where new stars condense."
                    ]
                ],
                [
                    'title' => 'Space Exploration History',
                    'facts' => [
                        "Sputnik 1 was the first artificial satellite launched into Earth orbit.",
                        "Yuri Gagarin was the first human to travel into outer space.",
                        "The Apollo 11 mission successfully landed the first humans on the Moon.",
                        "Robotic rovers explore planetary surfaces, sending back high-resolution data.",
                        "The Hubble Space Telescope bypassed atmospheric distortion to capture deep space views."
                    ]
                ],
                [
                    'title' => 'Earth’s Seasons Mechanics',
                    'facts' => [
                        "Earth's seasons are caused by its rotational axial tilt of 23.5 degrees.",
                        "During orbit, tilted hemispheres receive varying concentrations of sunlight.",
                        "Summer occurs in hemispheres tilted directly toward the Sun.",
                        "Equinoxes represent dates where both hemispheres receive equal light lengths.",
                        "Earth's distance from the Sun has negligible impact on annual seasons."
                    ]
                ],
                [
                    'title' => 'Black Holes Anatomy',
                    'facts' => [
                        "Black holes possess gravity fields so strong that even light cannot escape.",
                        "The event horizon is the boundary of no return surrounding black holes.",
                        "The singularity is the central point where mass is compressed to infinite density.",
                        "Stellar black holes form from the collapse of supermassive dying stars.",
                        "Supermassive black holes reside at the active centers of most major galaxies."
                    ]
                ],
                [
                    'title' => 'Asteroids & Comets',
                    'facts' => [
                        "Asteroids are rocky, metallic bodies orbiting primarily between Mars and Jupiter.",
                        "Comets are icy bodies releasing gas and dust when approaching the Sun.",
                        "A comet's glowing tail always points directly away from the Sun.",
                        "Meteors represent space debris burning up inside Earth's atmosphere.",
                        "Impact craters record historical collisions of space rocks with planetary bodies."
                    ]
                ],
                [
                    'title' => 'Mars Rover Exploration',
                    'facts' => [
                        "Mars rovers study geology and search for historical signs of liquid water.",
                        "Mars possesses a thin, carbon dioxide-dominated atmosphere and cold temperatures.",
                        "Rovers utilize scientific spectrometers to analyze mineral structures of rocks.",
                        "Olympus Mons on Mars is the largest volcano in the Solar System.",
                        "Robotic space probes verify that liquid water once flowed across Mars."
                    ]
                ],
                [
                    'title' => 'Gravity & Orbits Simulation',
                    'facts' => [
                        "Orbiting bodies fall continuously around primary attractors without colliding.",
                        "Kepler's laws dictate that planets sweep out equal orbital areas in equal times.",
                        "An orbit's speed increases when closer to the central gravity source.",
                        "Satellites maintain circular or elliptical paths at specific altitudes.",
                        "Escape velocity represents speed required to break free of gravitational bounds."
                    ]
                ],
                [
                    'title' => 'Universe Timeline',
                    'facts' => [
                        "The Big Bang occurred 13.8 billion years ago, initiating space and time.",
                        "The cosmic microwave background records early radiation of the cooling universe.",
                        "Early simple elements formed during the initial nuclear fusion minutes.",
                        "Gravity pulled matter together to organize early stars and galaxies.",
                        "Dark energy causes the expansion of the universe to accelerate."
                    ]
                ]
            ],
            'mathematics' => [
                [
                    'title' => '3D Coordinate Geometry',
                    'facts' => [
                        "3D coordinate spaces are defined using three orthogonal X, Y, and Z axes.",
                        "The origin point represents coordinates (0, 0, 0) where axes intersect.",
                        "The 3D distance formula calculates lengths between spatial points using coordinates.",
                        "Equations of spheres in 3D describe sets of points equidistant from centers.",
                        "Vector algebra simplifies geometric operations on objects in 3D."
                    ]
                ],
                [
                    'title' => 'Trigonometric Visualizer',
                    'facts' => [
                        "Trigonometry studies relationships between side lengths and angles of triangles.",
                        "Sine, cosine, and tangent ratios are defined on right-angled triangles.",
                        "The unit circle visualizes trigonometric functions over rotation angles.",
                        "Trigonometric wave functions repeat cycles every 360 degrees (2π radians).",
                        "The Pythagorean identity states that sine squared plus cosine squared equals one."
                    ]
                ],
                [
                    'title' => 'Calculus: Derivative Rates',
                    'facts' => [
                        "Derivatives measure the instantaneous rate of change of mathematical functions.",
                        "The derivative represents the geometric slope of tangent lines to curves.",
                        "Integration sums continuous slices to compute total areas under curves.",
                        "The Fundamental Theorem of Calculus links differentiation and integration directly.",
                        "Calculus optimizes systems by locating points where slopes equal zero."
                    ]
                ],
                [
                    'title' => 'Probability Interactive',
                    'facts' => [
                        "Probability measures the relative likelihood of target outcomes occurring.",
                        "The probability of any certain event is denoted mathematically as exactly 1.",
                        "Independent events have outcomes that do not influence subsequent trials.",
                        "Sample spaces compile all theoretically possible outcomes of an experiment.",
                        "The Law of Large Numbers dictates that trial averages converge to expected values."
                    ]
                ],
                [
                    'title' => 'Fractal Geometry',
                    'facts' => [
                        "Fractals are infinitely complex geometric patterns showcasing self-similarity.",
                        "Zooming into a fractal reveals nested repetitions of the overarching shape.",
                        "Fractal dimensions measure how detail changes with structural scale.",
                        "The Mandelbrot set is defined using simple recursive complex calculations.",
                        "Natural structures like coastlines, clouds, and ferns exhibit fractal patterns."
                    ]
                ],
                [
                    'title' => 'Pyramids & Polyhedra',
                    'facts' => [
                        "Polyhedra are 3D solids bounded by flat polygonal faces and straight edges.",
                        "Regular Platonic solids have identical regular polygonal faces meeting uniformly.",
                        "Euler's Formula states that Faces plus Vertices minus Edges equals exactly two.",
                        "A pyramid's volume equals one-third of its base area multiplied by height.",
                        "Prisms possess identical parallel polygonal bases connected by rectangular sides."
                    ]
                ],
                [
                    'title' => 'Vector Math Operations',
                    'facts' => [
                        "Vectors are mathematical quantities expressing both magnitude and direction.",
                        "Vector addition combines displacements geometrically head-to-tail.",
                        "The dot product calculates projection lengths, yielding scalar results.",
                        "The cross product yields vectors perpendicular to both input vectors.",
                        "Unit vectors possess a standard mathematical magnitude of exactly one."
                    ]
                ],
                [
                    'title' => 'Matrix Transformations',
                    'facts' => [
                        "Matrices represent rectangular arrays of numbers representing linear functions.",
                        "Matrix multiplication applies successive geometric operations on vectors.",
                        "Determinants characterize how matrices scale coordinate areas or volumes.",
                        "Identity matrices act as multiplicative identity elements, preserving vectors.",
                        "Inverse matrices reverse geometric transformations applied by original matrices."
                    ]
                ],
                [
                    'title' => 'Statistics Data Visuals',
                    'facts' => [
                        "Statistics organizes, analyzes, and represents numerical data sets.",
                        "Mean is the average, median is the middle, and mode is the most frequent.",
                        "Standard deviation measures data dispersion relative to the statistical mean.",
                        "Histograms group continuous data into bins to show distributions.",
                        "Scatter plots trace relationships between two continuous numeric variables."
                    ]
                ],
                [
                    'title' => 'Conic Sections Mechanics',
                    'facts' => [
                        "Conic sections are curves formed by intersecting planes with double cones.",
                        "Conic sections comprise circles, ellipses, parabolas, and hyperbolas.",
                        "An ellipse represents a curve where distance sums to two foci are constant.",
                        "A parabola represents points equidistant from a focal point and a directrix.",
                        "Conic equations help model orbits and focus light in telescopes."
                    ]
                ],
                [
                    'title' => 'Graphing Tool',
                    'facts' => [
                        "Graphing maps functions onto coordinate grids to analyze visual shapes.",
                        "Linear equations graph as straight lines showing constant rates of change.",
                        "Quadratic equations graph as symmetrical, U-shaped curves called parabolas.",
                        "Intersection points of graphs represent algebraic solutions of simultaneous systems.",
                        "Asymptotes are lines that curves approach closely but never intersect."
                    ]
                ],
                [
                    'title' => 'Matrix Linear Transforms',
                    'facts' => [
                        "Linear transformations preserve vector addition and scalar multiplication properties.",
                        "Linear transformations map the origin coordinate (0,0) to itself.",
                        "Rotation transformations rotate coordinate spaces around origins by angles.",
                        "Scaling transformations stretch or compress spaces along coordinate axes.",
                        "Eigenvectors are vectors whose directions are unchanged by transformations."
                    ]
                ]
            ]
        ];

        return $staticLessons[$subject] ?? [];
    }

    private function generateQuizQuestionsFromPointsList($lessonTitle, $points)
    {
        $totalPoints = count($points);
        
        // Pick 5 distributed indices to serve as correct answers
        $selectedIndices = [0, min(3, $totalPoints-4), min(6, $totalPoints-3), min(9, $totalPoints-2), $totalPoints-1];
        $selectedIndices = array_values(array_unique($selectedIndices));
        
        while (count($selectedIndices) < 5) {
            for ($i = 0; $i < $totalPoints; $i++) {
                if (!in_array($i, $selectedIndices)) {
                    $selectedIndices[] = $i;
                    break;
                }
            }
            if (count($selectedIndices) === $totalPoints) {
                $selectedIndices[] = 0;
            }
        }
        $selectedIndices = array_slice($selectedIndices, 0, 5);

        $questions = [];
        foreach ($selectedIndices as $idx) {
            $correctPoint = $points[$idx];

            // Build distractors strictly from the rest of the points of the same lesson
            $otherPoints = [];
            foreach ($points as $p) {
                if ($p !== $correctPoint) {
                    $otherPoints[] = $p;
                }
            }
            $otherPoints = array_values(array_unique(array_filter(array_map('trim', $otherPoints))));

            shuffle($otherPoints);
            $distractors = array_slice($otherPoints, 0, 3);
            
            while (count($distractors) < 3) {
                $distractors[] = "This interactive model illustrates key concepts of " . $lessonTitle . ".";
            }

            // Formulate specific question text based on the correct point keywords
            $questionText = $this->getRefinedQuestionText($correctPoint, $lessonTitle);

            $options = array_merge([$correctPoint], $distractors);
            shuffle($options);
            $correctIndex = array_search($correctPoint, $options);

            $questions[] = [
                'question' => $questionText,
                'options' => $options,
                'answer' => $correctIndex
            ];
        }

        return $questions;
    }

    private function getRefinedQuestionText($point, $lessonTitle)
    {
        $pointLower = strtolower($point);

        // Physics Keywords
        if (stripos($point, "First Law") !== false || stripos($point, "inertia") !== false) {
            return "What key principle is explained by Newton's First Law?";
        }
        if (stripos($point, "Second Law") !== false || stripos($point, "Force =") !== false || stripos($point, "F=ma") !== false) {
            return "How is Newton's Second Law mathematically or conceptually defined?";
        }
        if (stripos($point, "Third Law") !== false || stripos($point, "action") !== false) {
            return "What does Newton's Third Law state regarding action and reaction?";
        }
        if (stripos($point, "Friction") !== false) {
            return "What is the function of friction between contacting surfaces?";
        }
        if (stripos($point, "centripetal") !== false || stripos($point, "circular") !== false) {
            return "What force is required to maintain uniform circular motion?";
        }
        if (stripos($point, "tides") !== false || stripos($point, "Moon's gravitational") !== false) {
            return "What primary cosmic interaction causes Earth's ocean tides?";
        }
        if (stripos($point, "gravity") !== false || stripos($point, "gravitational") !== false) {
            return "What fundamental rule governs gravitational force between two bodies?";
        }
        if (stripos($point, "Ohm's Law") !== false) {
            return "What relationship is defined by Ohm's Law in electric circuits?";
        }
        if (stripos($point, "Series") !== false) {
            return "What is a major characteristic of a series circuit arrangement?";
        }
        if (stripos($point, "Parallel") !== false) {
            return "What is a major characteristic of a parallel circuit arrangement?";
        }
        if (stripos($point, "refraction") !== false || stripos($point, "bends") !== false) {
            return "What phenomenon describes the bending of light as it changes mediums?";
        }
        if (stripos($point, "reflection") !== false || stripos($point, "bounce") !== false) {
            return "How is the physical Law of Reflection defined?";
        }
        if (stripos($point, "convex") !== false) {
            return "What is the primary action of a convex lens on incoming parallel light rays?";
        }
        if (stripos($point, "sound waves") !== false || stripos($point, "sound travels") !== false) {
            return "What is a key physical rule of sound wave propagation?";
        }
        if (stripos($point, "waves") !== false || stripos($point, "transverse") !== false || stripos($point, "longitudinal") !== false) {
            return "How are physical waves and their energy transfers characterized?";
        }
        if (stripos($point, "nuclear") !== false || stripos($point, "fission") !== false || stripos($point, "fusion") !== false) {
            return "What is a core principle behind nuclear energy and reactions?";
        }
        if (stripos($point, "thermodynamics") !== false || stripos($point, "entropy") !== false || stripos($point, "absolute zero") !== false) {
            return "What is a primary law or principle studied in thermodynamics?";
        }
        if (stripos($point, "projectile") !== false || stripos($point, "trajectory") !== false) {
            return "How is the physical trajectory and motion of a projectile defined?";
        }
        if (stripos($point, "quantum") !== false || stripos($point, "uncertainty principle") !== false || stripos($point, "entanglement") !== false) {
            return "What quantum-scale behavior is described in modern particle physics?";
        }

        // Biology Keywords
        if (stripos($point, "chambers") !== false || stripos($point, "atria") !== false || stripos($point, "ventricles") !== false) {
            return "What is the chamber structure of the human heart?";
        }
        if (stripos($point, "right atrium") !== false || (stripos($point, "right") !== false && stripos($point, "deoxygenated") !== false)) {
            return "Which heart chamber receives oxygen-poor blood from the body?";
        }
        if (stripos($point, "left atrium") !== false || (stripos($point, "left") !== false && stripos($point, "lungs") !== false)) {
            return "Which heart chamber receives oxygen-rich blood from the lungs?";
        }
        if (stripos($point, "left ventricle") !== false) {
            return "Which heart chamber is responsible for pumping oxygenated blood to the body?";
        }
        if (stripos($point, "valves") !== false || stripos($point, "prevent") !== false) {
            return "What is the primary physiological function of heart valves?";
        }
        if (stripos($point, "SA node") !== false || stripos($point, "heartbeat") !== false) {
            return "What pacemaker node triggers and regulates the human heartbeat?";
        }
        if (stripos($point, "digestion") !== false && (stripos($point, "mouth") !== false || stripos($point, "chewing") !== false)) {
            return "Where does mechanical and chemical digestion begin in humans?";
        }
        if (stripos($point, "esophagus") !== false || stripos($point, "peristalsis") !== false) {
            return "What muscular process moves food through the esophagus?";
        }
        if (stripos($point, "stomach") !== false || stripos($point, "acid") !== false) {
            return "What does the stomach utilize to digest protein molecules?";
        }
        if (stripos($point, "small intestine") !== false || stripos($point, "absorb") !== false) {
            return "What organ serves as the principal site for nutrient absorption?";
        }
        if (stripos($point, "large intestine") !== false || stripos($point, "water") !== false) {
            return "What is the primary role of the large intestine in digestion?";
        }
        if (stripos($point, "alveoli") !== false || stripos($point, "gas exchange") !== false) {
            return "Where does the gas exchange between air and blood vessels take place?";
        }
        if (stripos($point, "diaphragm") !== false) {
            return "Which muscle contracts downward to trigger pulmonary inhalation?";
        }
        if (stripos($point, "cerebrum") !== false) {
            return "Which brain region is responsible for reasoning, speech, and sensory processing?";
        }
        if (stripos($point, "cerebellum") !== false) {
            return "Which brain region coordinates posture, motor control, and balance?";
        }
        if (stripos($point, "brainstem") !== false) {
            return "Which part of the brain controls autonomic survival functions like breathing?";
        }
        if (stripos($point, "skeleton") !== false || stripos($point, "206") !== false) {
            return "How many bones form the adult human skeletal framework?";
        }
        if (stripos($point, "marrow") !== false) {
            return "Which skeletal component is responsible for synthesizing blood cells?";
        }
        if (stripos($point, "chlorophyll") !== false || stripos($point, "absorb") !== false) {
            return "What role does chlorophyll play in plant chloroplasts?";
        }
        if (stripos($point, "photosynthesis") !== false || stripos($point, "light energy") !== false) {
            return "What is the primary function and outcome of photosynthesis?";
        }
        if (stripos($point, "stomata") !== false) {
            return "What leaf pores regulate gas exchange in plants?";
        }
        if (stripos($point, "wall") !== false || stripos($point, "cellulose") !== false) {
            return "What rigid structure provides mechanical support to plant cells?";
        }
        if (stripos($point, "mitochondria") !== false || stripos($point, "ATP") !== false) {
            return "Why are mitochondria referred to as the powerhouse of the cell?";
        }
        if (stripos($point, "DNA") !== false || stripos($point, "double") !== false) {
            return "Which statement describes the molecular double helix structure of DNA?";
        }

        // Chemistry Keywords
        if (stripos($point, "proton") !== false || stripos($point, "nucleus") !== false) {
            return "Which subparticle resides in the central atomic nucleus and carries a positive charge?";
        }
        if (stripos($point, "neutron") !== false) {
            return "Which subparticle inside the atomic nucleus has zero electrical charge?";
        }
        if (stripos($point, "electron") !== false || stripos($point, "orbit") !== false) {
            return "Which subparticle possesses a negative charge and orbits the atomic nucleus?";
        }
        if (stripos($point, "atomic number") !== false) {
            return "What represents the precise count of protons inside an atom's nucleus?";
        }
        if (stripos($point, "isotopes") !== false) {
            return "What term describes atoms of the same element that have varying counts of neutrons?";
        }
        if (stripos($point, "periodic table") !== false) {
            return "How are chemical elements arranged in the modern periodic table?";
        }
        if (stripos($point, "noble gases") !== false) {
            return "Why are noble gases chemically inert and stable?";
        }
        if (stripos($point, "alkali metals") !== false) {
            return "Why are alkali metals highly reactive in nature?";
        }
        if (stripos($point, "ionic") !== false) {
            return "How do ionic bonds form between different atoms?";
        }
        if (stripos($point, "covalent") !== false) {
            return "How do covalent bonds form between different atoms?";
        }
        if (stripos($point, "molecule") !== false) {
            return "What constitutes a stable group of chemically bonded atoms?";
        }
        if (stripos($point, "pH scale") !== false || stripos($point, "pH values") !== false) {
            return "What does the logarithmic pH scale measure in solutions?";
        }
        if (stripos($point, "acids") !== false || stripos($point, "acidic") !== false) {
            return "What active ions do acids release when dissolved in water?";
        }
        if (stripos($point, "bases") !== false || stripos($point, "hydroxide") !== false) {
            return "What active ions do bases yield in aqueous solutions?";
        }
        if (stripos($point, "neutralization") !== false) {
            return "What products are formed during an acid-base neutralization reaction?";
        }
        if (stripos($point, "solid particles") !== false || stripos($point, "solid") !== false) {
            return "How are particles structurally arranged within a solid?";
        }
        if (stripos($point, "liquid") !== false) {
            return "What is a main physical property of particles in a liquid state?";
        }
        if (stripos($point, "gas particles") !== false || stripos($point, "gas") !== false) {
            return "How do particles behave in a gaseous state of matter?";
        }
        if (stripos($point, "electrolysis") !== false) {
            return "What chemical process uses direct electrical currents to drive non-spontaneous reactions?";
        }
        if (stripos($point, "cathode") !== false) {
            return "What is the role of the negative electrode (cathode) in electrolysis?";
        }
        if (stripos($point, "anode") !== false) {
            return "What is the role of the positive electrode (anode) in electrolysis?";
        }
        if (stripos($point, "exothermic") !== false) {
            return "What is a key thermodynamic characteristic of an exothermic chemical reaction?";
        }
        if (stripos($point, "endothermic") !== false) {
            return "What is a key thermodynamic characteristic of an endothermic chemical reaction?";
        }
        if (stripos($point, "catalyst") !== false) {
            return "What is the function of a catalyst in a chemical reaction?";
        }
        if (stripos($point, "carbon") !== false || stripos($point, "valence") !== false) {
            return "How many valence electrons does carbon possess for forming covalent chains?";
        }
        if (stripos($point, "hydrocarbons") !== false) {
            return "What compose organic compounds known as hydrocarbons?";
        }
        if (stripos($point, "crystal") !== false || stripos($point, "lattice") !== false) {
            return "What term describes the repeating 3D spatial grids found in crystals?";
        }

        // Astronomy Keywords
        if (stripos($point, "Sun") !== false || stripos($point, "99.8%") !== false) {
            return "What body contains over 99.8% of the total mass of our Solar System?";
        }
        if (stripos($point, "asteroid belt") !== false) {
            return "Where does the asteroid belt reside in our Solar System?";
        }
        if (stripos($point, "Moon phases") !== false || stripos($point, "phases") !== false) {
            return "What causes the different lunar phases visible from Earth?";
        }
        if (stripos($point, "tidally locked") !== false) {
            return "Why does the Moon show only one hemisphere to Earth?";
        }
        if (stripos($point, "stars") !== false || stripos($point, "constellations") !== false) {
            return "What are stars primarily powered by in their cores?";
        }
        if (stripos($point, "supernova") !== false) {
            return "What cataclysmic event marks the death of a massive star?";
        }
        if (stripos($point, "black holes") !== false || stripos($point, "event horizon") !== false) {
            return "What defines a black hole in modern astronomy?";
        }
        if (stripos($point, "Milky Way") !== false || stripos($point, "galaxy") !== false) {
            return "What type of galaxy is our home galaxy, the Milky Way?";
        }
        if (stripos($point, "seasons") !== false || stripos($point, "axial tilt") !== false) {
            return "What is the primary cause of Earth's annual seasons?";
        }
        if (stripos($point, "comet") !== false || stripos($point, "tail") !== false) {
            return "Where does a comet's glowing tail always point relative to the Sun?";
        }

        // Mathematics Keywords
        if (stripos($point, "coordinate") !== false || stripos($point, "axes") !== false) {
            return "How are 3D coordinate spaces mathematically defined?";
        }
        if (stripos($point, "origin") !== false) {
            return "What coordinates define the origin point in a 3D coordinate space?";
        }
        if (stripos($point, "trigonometry") !== false || stripos($point, "triangle") !== false) {
            return "What does the branch of mathematics known as trigonometry study?";
        }
        if (stripos($point, "Pythagorean") !== false) {
            return "What relationship is defined by the fundamental Pythagorean identity?";
        }
        if (stripos($point, "derivatives") !== false || stripos($point, "derivative") !== false) {
            return "What do mathematical derivatives measure in calculus?";
        }
        if (stripos($point, "integration") !== false) {
            return "What mathematical operation sums continuous slices to calculate areas under curves?";
        }
        if (stripos($point, "probability") !== false) {
            return "What does probability mathematically measure?";
        }
        if (stripos($point, "fractal") !== false) {
            return "What is a key characteristic of fractal geometry?";
        }
        if (stripos($point, "polyhedra") !== false || stripos($point, "Platonic") !== false) {
            return "What defines a 3D polyhedron in geometry?";
        }
        if (stripos($point, "vector") !== false) {
            return "What physical and mathematical quantities express both magnitude and direction?";
        }
        if (stripos($point, "matrix") !== false || stripos($point, "matrices") !== false) {
            return "What rectangular arrays of numbers are used to represent linear transformations?";
        }

        // Default Generalized Question
        return "Based on the key learning points for " . $lessonTitle . ", which of the following is correct?";
    }
}
