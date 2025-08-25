"use client"

import { useState } from "react"
import Link from "next/link"
import { Plus, Calendar, MapPin, Eye, Edit, Trash2 } from "lucide-react"

// Mock data - replace with your actual data fetching
const mockEvents = [
  {
    id: 1,
    title: "Tokyo Drift Night",
    date: "2024-01-15",
    location: "Tokyo Bay",
    description: "Experience the ultimate drift night with professional drivers and stunning cars.",
    image: "/night-drift.png",
  },
  {
    id: 2,
    title: "Supercar Sunday",
    date: "2024-01-22",
    location: "Beverly Hills",
    description: "Join us for an exclusive supercar gathering in the heart of Beverly Hills.",
    image: "/placeholder-pgwms.png",
  },
  {
    id: 3,
    title: "Classic Car Show",
    date: "2024-02-05",
    location: "Monterey",
    description: "Celebrate automotive history with rare and classic vehicles.",
    image: "/vintage-car-display.png",
  },
]

export default function EventsPage() {
  const [events] = useState(mockEvents)

  return (
    <div className="pt-24 pb-20 px-4 sm:px-6 lg:px-8">
      <div className="max-w-7xl mx-auto">
        {/* Header */}
        <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-12">
          <div>
            <h1 className="text-4xl sm:text-5xl font-bold mb-4">
              <span className="bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent">Events</span>
            </h1>
            <p className="text-xl text-gray-400">Discover and join our exclusive automotive events</p>
          </div>
          <Link
            href="/events/create"
            className="mt-6 sm:mt-0 flex items-center space-x-2 px-6 py-3 bg-white text-black rounded-full font-semibold hover:bg-gray-100 transition-all duration-300"
          >
            <Plus size={20} />
            <span>Add Event</span>
          </Link>
        </div>

        {/* Events Grid */}
        {events.length > 0 ? (
          <div className="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-8">
            {events.map((event) => (
              <EventCard key={event.id} event={event} />
            ))}
          </div>
        ) : (
          <div className="text-center py-20">
            <Calendar size={64} className="mx-auto text-gray-600 mb-4" />
            <p className="text-xl text-gray-400">No events available</p>
          </div>
        )}
      </div>
    </div>
  )
}

function EventCard({ event }: { event: any }) {
  return (
    <div className="group">
      <div className="h-full rounded-3xl bg-white/5 backdrop-blur-sm border border-white/10 hover:bg-white/10 hover:border-white/20 transition-all duration-300 overflow-hidden">
        {/* Image */}
        <div className="relative h-48 overflow-hidden">
          <img
            src={event.image || "/placeholder.svg"}
            alt={event.title}
            className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
          />
          <div className="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent" />
        </div>

        {/* Content */}
        <div className="p-6">
          <h3 className="text-xl font-bold mb-3 text-white group-hover:text-gray-100 transition-colors duration-300">
            {event.title}
          </h3>

          <div className="flex items-center space-x-4 mb-4 text-gray-400">
            <div className="flex items-center space-x-2">
              <Calendar size={16} />
              <span className="text-sm">{new Date(event.date).toLocaleDateString()}</span>
            </div>
            <div className="flex items-center space-x-2">
              <MapPin size={16} />
              <span className="text-sm">{event.location}</span>
            </div>
          </div>

          <p className="text-gray-400 mb-6 line-clamp-2">{event.description}</p>

          {/* Actions */}
          <div className="flex items-center justify-between">
            <Link
              href={`/events/${event.id}`}
              className="flex items-center space-x-2 text-white hover:text-gray-300 transition-colors duration-300"
            >
              <Eye size={16} />
              <span className="text-sm font-medium">View Details</span>
            </Link>

            <div className="flex items-center space-x-3">
              <Link
                href={`/events/${event.id}/edit`}
                className="p-2 rounded-lg bg-white/10 hover:bg-white/20 transition-all duration-300"
              >
                <Edit size={16} />
              </Link>
              <button className="p-2 rounded-lg bg-red-500/20 hover:bg-red-500/30 text-red-400 transition-all duration-300">
                <Trash2 size={16} />
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  )
}
