"use client"

import { useState } from "react"
import Link from "next/link"
import { Plus, Camera, Eye, Edit, Trash2 } from "lucide-react"

// Mock data
const mockGallery = [
  {
    id: 1,
    title: "Midnight Drive",
    image: "/night-city-sports-car.png",
  },
  {
    id: 2,
    title: "Track Day",
    image: "/race-car-on-track.png",
  },
  {
    id: 3,
    title: "Car Meet",
    image: "/placeholder-jsie4.png",
  },
  {
    id: 4,
    title: "Sunset Cruise",
    image: "/placeholder-oa0vj.png",
  },
  {
    id: 5,
    title: "Garage Life",
    image: "/luxury-car-modern-garage.png",
  },
  {
    id: 6,
    title: "Mountain Drive",
    image: "/sports-car-mountain-road.png",
  },
]

export default function GalleryPage() {
  const [gallery] = useState(mockGallery)

  return (
    <div className="pt-24 pb-20 px-4 sm:px-6 lg:px-8">
      <div className="max-w-7xl mx-auto">
        {/* Header */}
        <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-12">
          <div>
            <h1 className="text-4xl sm:text-5xl font-bold mb-4">
              <span className="bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent">Gallery</span>
            </h1>
            <p className="text-xl text-gray-400">Explore our curated automotive photography collection</p>
          </div>
          <Link
            href="/gallery/create"
            className="mt-6 sm:mt-0 flex items-center space-x-2 px-6 py-3 bg-white text-black rounded-full font-semibold hover:bg-gray-100 transition-all duration-300"
          >
            <Plus size={20} />
            <span>Add Photo</span>
          </Link>
        </div>

        {/* Gallery Grid */}
        {gallery.length > 0 ? (
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            {gallery.map((item) => (
              <GalleryCard key={item.id} item={item} />
            ))}
          </div>
        ) : (
          <div className="text-center py-20">
            <Camera size={64} className="mx-auto text-gray-600 mb-4" />
            <p className="text-xl text-gray-400">No photos available</p>
          </div>
        )}
      </div>
    </div>
  )
}

function GalleryCard({ item }: { item: any }) {
  return (
    <div className="group">
      <div className="relative rounded-2xl overflow-hidden bg-white/5 backdrop-blur-sm border border-white/10 hover:border-white/20 transition-all duration-300">
        {/* Image */}
        <div className="relative aspect-square overflow-hidden">
          <img
            src={item.image || "/placeholder.svg"}
            alt={item.title}
            className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
          />
          <div className="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300" />

          {/* Overlay Actions */}
          <div className="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            <div className="flex items-center space-x-3">
              <Link
                href={`/gallery/${item.id}`}
                className="p-3 rounded-full bg-white/20 backdrop-blur-sm hover:bg-white/30 transition-all duration-300"
              >
                <Eye size={20} className="text-white" />
              </Link>
              <Link
                href={`/gallery/${item.id}/edit`}
                className="p-3 rounded-full bg-white/20 backdrop-blur-sm hover:bg-white/30 transition-all duration-300"
              >
                <Edit size={20} className="text-white" />
              </Link>
              <button className="p-3 rounded-full bg-red-500/20 backdrop-blur-sm hover:bg-red-500/30 transition-all duration-300">
                <Trash2 size={20} className="text-red-400" />
              </button>
            </div>
          </div>
        </div>

        {/* Title */}
        <div className="p-4">
          <h3 className="text-lg font-semibold text-white group-hover:text-gray-100 transition-colors duration-300">
            {item.title}
          </h3>
        </div>
      </div>
    </div>
  )
}
