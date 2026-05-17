export default function Dashboard() {
  const user = JSON.parse(localStorage.getItem('user'))

  return (
    <main>
      <h1>Dashboard</h1>
      <p> NovaCampus, {user?.email}</p>
    </main>
  )
}