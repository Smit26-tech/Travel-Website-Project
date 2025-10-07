const eventData = [
  { title: "AI Seminar", date: "2025-09-05", location: "Auditorium" },
  { title: "Hackathon", date: "2025-09-10", location: "Lab 1" },
  { title: "Tech Talk", date: "2025-09-12", location: "Online" }
];

const studentDataJSON = `
[
  { "name": "Smit", "major": "Computer Science", "year": "first" },
  { "name": "Meet", "major": "Mechanical Engineering", "year": "second" },
  { "name": "Yug", "major": "Business", "year": "third" },
  { "name": "Jinay", "major": "Mathematics", "year": "Fourth" },
  { "name": "Aryan", "major": "Physics", "year": "second" },
  { "name": "Het", "major": "Chemistry", "year": "first" }
]
`;

const studentData = JSON.parse(studentDataJSON);

function renderEvents(events) {
  const container = document.getElementById('events');
  container.innerHTML = '';
  events.forEach(event => {
    const card = document.createElement('div');
    card.className = 'card';
    card.innerHTML = `
      <h3>${event.title}</h3>
      <p><strong>Date:</strong> ${event.date}</p>
      <p><strong>Location:</strong> ${event.location}</p>
    `;
    container.appendChild(card);
  });
}

function renderStudents(students) {
  const container = document.getElementById('students');
  container.innerHTML = '';
  students.forEach(student => {
    const card = document.createElement('div');
    card.className = 'card';
    card.innerHTML = `
      <h3>${student.name}</h3>
      <p><strong>Major:</strong> ${student.major}</p>
      <p><strong>Year:</strong> ${student.year}</p>
    `;
    container.appendChild(card);
  });
}

const studentsPerPage = 3;
let currentPage = 1;

function paginate(array, pageSize, pageNumber) {
  return array.slice((pageNumber - 1) * pageSize, pageNumber * pageSize);
}

function renderPagination(totalItems, itemsPerPage) {
  const pageCount = Math.ceil(totalItems / itemsPerPage);
  const container = document.getElementById('pagination-controls');
  container.innerHTML = '';
  for (let i = 1; i <= pageCount; i++) {
    const btn = document.createElement('button');
    btn.className = 'page-btn';
    btn.textContent = i;
    btn.onclick = () => {
      currentPage = i;
      updateStudents();
      setActiveButton(i);
    };
    container.appendChild(btn);
  }
  setActiveButton(currentPage);
}

function setActiveButton(page) {
  const buttons = document.querySelectorAll('.page-btn');
  buttons.forEach((btn, idx) => {
    btn.classList.toggle('active', idx + 1 === page);
  });
}

function updateStudents() {
  const pagedStudents = paginate(studentData, studentsPerPage, currentPage);
  renderStudents(pagedStudents);
}

renderEvents(eventData);
renderPagination(studentData.length, studentsPerPage);
updateStudents();