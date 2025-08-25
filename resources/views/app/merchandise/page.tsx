"use client"

import { useState } from "react"
import Link from "next/link"
import { Plus, ShoppingBag, Eye, Edit, Trash2 } from "lucide-react"

// Mock data
const mockMerchandise = [
  {
    id: 1,
    name: "OnlyCars Premium T-Shirt",
    price: 299000,
    description: "Premium cotton t-shirt with exclusive OnlyCars design",
    image: "/placeholder-s2dyq.png",
  },
  {
    id: 2,
    name: "Racing Jacket",
    price: 899000,
    description: "Professional racing jacket with OnlyCars branding",
    image: "/black-racing-jacket.png",
  },
  {
    id: 3,
    name: "Car Care Kit",
    price: 450000,
    description: "Complete car detailing kit for automotive enthusiasts",
    image: "/placeholder.svg?height=400&width=400",
  },
  {
    id: 4,
    name: "OnlyCars Cap",
    price: 199000,
    description: "Stylish cap with embroidered OnlyCars logo",
    image: "/placeholder.svg?height=400&width=400",
  },
]

export default function MerchandisePage() {
  const [merchandise] = useState(mockMerchandise)

  return (
    <div className="pt-24 pb-20 px-4 sm:px-6 lg:px-8">
      <div className="max-w-7xl mx-auto">
        {/* Header */}
        <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-12">
          <div>
            <h1 className="text-4xl sm:text-5xl font-bold mb-4">
              <span className="bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent">Merchandise</span>
            </h1>
            <p className="text-xl text-gray-400">Shop exclusive OnlyCars merchandise and accessories</p>
          </div>
          <Link
            href="/merchandise/create"
            className="mt-6 sm:mt-0 flex items-center space-x-2 px-6 py-3 bg-white text-black rounded-full font-semibold hover:bg-gray-100 transition-all duration-300"
          >
            <Plus size={20} />
            <span>Add Product</span>
          </Link>
        </div>

        {/* Merchandise Grid */}
        {merchandise.length > 0 ? (
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            {merchandise.map((item) => (
              <MerchandiseCard key={item.id} item={item} />
            ))}
          </div>
        ) : (
          <div className="text-center py-20">
            <ShoppingBag size={64} className="mx-auto text-gray-600 mb-4" />
            <p className="text-xl text-gray-400">No merchandise available</p>
          </div>
        )}
      </div>
    </div>
  )
}

function MerchandiseCard({ item }: { item: any }) {
  const formatPrice = (price: number) => {
    return new Intl.NumberFormat("id-ID", {
      style: "currency",
      currency: "IDR",
      minimumFractionDigits: 0,
    }).format(price)
  }

  return (
    <div className="group">
      <div className="h-full rounded-3xl bg-white/5 backdrop-blur-sm border border-white/10 hover:bg-white/10 hover:border-white/20 transition-all duration-300 overflow-hidden">
        {/* Image */}
        <div className="relative aspect-square overflow-hidden">
          <img
            src={item.image || "/placeholder.svg"}
            alt={item.name}
            className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
          />
          <div className="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300" />
        </div>

        {/* Content */}
        <div className="p-6">
          <h3 className="text-xl font-bold mb-2 text-white group-hover:text-gray-100 transition-colors duration-300">
            {item.name}
          </h3>

          <p className="text-2xl font-bold text-white mb-3">{formatPrice(item.price)}</p>

          <p className="text-gray-400 mb-6 line-clamp-2">{item.description}</p>

          {/* Actions */}
          <div className="flex items-center justify-between">
            <Link
              href={`/merchandise/${item.id}`}
              className="flex items-center space-x-2 text-white hover:text-gray-300 transition-colors duration-300"
            >
              <Eye size={16} />
              <span className="text-sm font-medium">View Details</span>
            </Link>

            <div className="flex items-center space-x-3">
              <Link
                href={`/merchandise/${item.id}/edit`}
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
